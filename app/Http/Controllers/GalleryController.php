<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    private function applySearch($query, ?string $q)
    {
        if (! $q) {
            return $query;
        }

        return $query->where(function ($w) use ($q) {
            $like = "%{$q}%";
            $w->where('title', 'ilike', $like)
                ->orWhere('technique', 'ilike', $like)
                ->orWhere('paper_size', 'ilike', $like)
                ->orWhere('dimensions', 'ilike', $like)
                ->orWhere('year', 'ilike', $like)
                ->orWhere('description', 'ilike', $like)
                ->orWhereHas('category', fn ($c) => $c->where('title', 'ilike', $like));
        });
    }

    private function galleryContext(Request $request, $query, ?string $activeSlug = null, $category = null, bool $mine = false): array
    {
        $categories = GalleryCategory::withCount('images')->orderBy('title')->get();
        $q = trim((string) $request->query('q', ''));
        $query = $this->applySearch($query, $q);
        $total = (clone $query)->count();

        return [
            'images' => $query->paginate(12)->withQueryString(),
            'categories' => $categories,
            'total_count' => $total,
            'active_slug' => $activeSlug,
            'category' => $category,
            'mine' => $mine,
            'q' => $q,
        ];
    }

    public function index(Request $request)
    {
        $query = GalleryImage::where('is_public', true)
            ->orderBy('order')->orderByDesc('created_date');

        return view('gallery.gallery', $this->galleryContext($request, $query));
    }

    public function category(Request $request, string $slug)
    {
        $category = GalleryCategory::where('slug', $slug)->firstOrFail();
        $query = $category->images()->where('is_public', true)
            ->orderBy('order')->orderByDesc('created_date');

        return view('gallery.gallery', $this->galleryContext($request, $query, $slug, $category));
    }

    public function show(string $slug)
    {
        $image = GalleryImage::where('slug', $slug)->firstOrFail();
        if (! $image->is_public && Auth::id() !== $image->user_id) {
            return redirect()->route('gallery.gallery_list');
        }

        $related = $image->category_id
            ? GalleryImage::where('category_id', $image->category_id)
                ->where('id', '!=', $image->id)->limit(4)->get()
            : collect();

        return view('gallery.image_details', ['image' => $image, 'related' => $related]);
    }

    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $this->validateImage($request);
            $data['user_id'] = Auth::id();
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('gallery_images', 'public');
            }
            GalleryImage::create($data);

            return redirect()->route('gallery.gallery_list')->with('success', 'Obra publicada correctamente');
        }

        return view('gallery.add_image', ['gallery_categories' => GalleryCategory::all()]);
    }

    public function editOrUpdate(Request $request, int $pk)
    {
        $image = GalleryImage::findOrFail($pk);
        if (Auth::id() !== $image->user_id) {
            return redirect()->route('gallery.image_details', $image->slug);
        }

        if ($request->isMethod('post')) {
            $data = $this->validateImage($request);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('gallery_images', 'public');
            }
            $image->update($data);

            return redirect()->route('gallery.image_details', $image->slug)->with('success', 'Obra actualizada');
        }

        return view('gallery.edit_image', [
            'image' => $image,
            'gallery_categories' => GalleryCategory::all(),
        ]);
    }

    public function destroy(int $pk)
    {
        $image = GalleryImage::findOrFail($pk);
        if (Auth::id() !== $image->user_id) {
            return redirect()->route('gallery.image_details', $image->slug);
        }
        $image->delete();

        return redirect()->route('gallery.gallery_list')->with('success', 'Obra eliminada');
    }

    public function mine(Request $request)
    {
        if ($delete = $request->query('delete')) {
            $image = GalleryImage::findOrFail($delete);
            if (Auth::id() !== $image->user_id) {
                return redirect()->route('gallery.gallery_list');
            }
            $image->delete();

            return redirect()->route('gallery.my_gallery')->with('success', 'Obra eliminada');
        }

        $query = Auth::user()->galleryImages()->orderBy('order')->orderByDesc('created_date');

        return view('gallery.gallery', $this->galleryContext($request, $query, mine: true));
    }

    public function reorder(Request $request)
    {
        $ids = array_filter(explode(',', (string) $request->input('order', '')));
        foreach (array_values($ids) as $index => $id) {
            GalleryImage::where('id', $id)->where('user_id', Auth::id())->update(['order' => $index]);
        }

        return response()->json(['ok' => true, 'count' => count($ids)]);
    }

    public function toggleVisibility(int $pk)
    {
        $image = GalleryImage::findOrFail($pk);
        if (Auth::id() !== $image->user_id) {
            return redirect()->route('gallery.gallery_list');
        }
        $image->is_public = ! $image->is_public;
        $image->save();

        $msg = $image->is_public
            ? "«{$image->title}» ahora es visible en la galería"
            : "«{$image->title}» se ocultó de la galería";

        return redirect()->route('gallery.my_gallery')->with('success', $msg);
    }

    // ---------- Categories ----------

    public function manageCategories(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = trim((string) $request->input('title'));
            if ($title) {
                $category = GalleryCategory::firstOrCreate(
                    ['title' => $title, 'slug' => Str::slug($title)]
                );
                $category->title_en = trim((string) $request->input('title_en'));
                $category->save();
            }

            return redirect()->route('gallery.manage_gallery_categories')->with('success', 'Colección creada');
        }

        return view('gallery.manage_gallery_categories', [
            'categories' => GalleryCategory::orderByDesc('created_date')->get(),
        ]);
    }

    public function editCategory(Request $request, int $category_id)
    {
        $category = GalleryCategory::findOrFail($category_id);
        if ($request->isMethod('post')) {
            $newTitle = trim((string) $request->input('title'));
            if ($newTitle) {
                $category->title = $newTitle;
                $category->title_en = trim((string) $request->input('title_en'));
                $category->save();
            }
        }

        return redirect()->route('gallery.manage_gallery_categories')->with('success', 'Colección actualizada');
    }

    public function deleteCategory(int $category_id)
    {
        GalleryCategory::findOrFail($category_id)->delete();

        return redirect()->route('gallery.manage_gallery_categories')->with('success', 'Colección eliminada');
    }

    private function validateImage(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:250',
            'title_en' => 'nullable|string|max:250',
            'category_id' => 'nullable|exists:gallery_categories,id',
            'image' => 'nullable|image',
            'technique' => 'nullable|string|max:150',
            'technique_en' => 'nullable|string|max:150',
            'paper_size' => 'nullable|string|max:100',
            'paper_size_en' => 'nullable|string|max:100',
            'dimensions' => 'nullable|string|max:100',
            'dimensions_en' => 'nullable|string|max:100',
            'year' => 'nullable|string|max:10',
            'available' => 'nullable|boolean',
            'is_premium' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);
    }
}
