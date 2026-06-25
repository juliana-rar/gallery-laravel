<?php

namespace App\Http\Controllers;

use App\Models\Miscellany;
use App\Models\MiscellanyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MiscellanyController extends Controller
{
    public function index()
    {
        $events = Miscellany::orderBy('order')->orderByDesc('id')->paginate(24);
        $categories = MiscellanyCategory::withCount('items')->orderBy('title')->get();

        return view('miscellany.list', [
            'events' => $events,
            'categories' => $categories,
            'category' => null,
            'active_slug' => null,
        ]);
    }

    public function category(string $slug)
    {
        $category = MiscellanyCategory::where('slug', $slug)->firstOrFail();
        $events = $category->items()->orderBy('order')->orderByDesc('id')->paginate(24);
        $categories = MiscellanyCategory::withCount('items')->orderBy('title')->get();

        return view('miscellany.list', [
            'events' => $events,
            'category' => $category,
            'categories' => $categories,
            'active_slug' => $category->slug,
        ]);
    }

    public function show(string $slug)
    {
        $event = Miscellany::where('slug', $slug)->firstOrFail();

        return view('miscellany.details', [
            'event' => $event,
            'category' => $event->category,
        ]);
    }

    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $this->validateEvent($request);
            $data['user_id'] = Auth::id();
            $this->attachFiles($request, $data);
            Miscellany::create($data);

            return redirect()->route('miscellany.my_miscellany')->with('success', 'Pieza creada correctamente');
        }

        return view('miscellany.add', ['event_categories' => MiscellanyCategory::all()]);
    }

    public function editOrUpdate(Request $request, string $slug)
    {
        $event = Miscellany::where('slug', $slug)->firstOrFail();
        if (Auth::id() !== $event->user_id) {
            return redirect()->route('miscellany.miscellany_list');
        }

        if ($request->isMethod('post')) {
            $data = $this->validateEvent($request);
            $this->attachFiles($request, $data);
            $event->update($data);

            return redirect()->route('miscellany.miscellany_list')->with('success', 'Pieza actualizada correctamente');
        }

        return view('miscellany.update', [
            'event' => $event,
            'event_categories' => MiscellanyCategory::all(),
        ]);
    }

    public function mine(Request $request)
    {
        if ($delete = $request->query('delete')) {
            $event = Miscellany::findOrFail($delete);
            if (Auth::id() !== $event->user_id) {
                return redirect()->route('core.home');
            }
            $event->delete();

            return redirect()->route('miscellany.my_miscellany')->with('success', 'Tu pieza ha sido eliminada!');
        }

        return view('miscellany.mine', [
            'events' => Auth::user()->miscellanies()->orderBy('order')->orderByDesc('id')->get(),
            'event_categories' => MiscellanyCategory::orderByDesc('created_date')->get(),
        ]);
    }

    public function reorder(Request $request)
    {
        $ids = array_filter(explode(',', (string) $request->input('order', '')));
        foreach (array_values($ids) as $index => $id) {
            Miscellany::where('id', $id)->where('user_id', Auth::id())->update(['order' => $index]);
        }

        return response()->json(['ok' => true, 'count' => count($ids)]);
    }

    public function manageCategories(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = $request->input('title');
            if ($title) {
                MiscellanyCategory::create([
                    'title' => $title,
                    'title_en' => trim((string) $request->input('title_en')),
                ]);
            }

            return redirect()->route('miscellany.manage_miscellany_categories');
        }

        return view('miscellany.manage_categories', [
            'event_categories' => MiscellanyCategory::orderByDesc('created_date')->get(),
        ]);
    }

    public function editCategory(Request $request, int $category_id)
    {
        $category = MiscellanyCategory::findOrFail($category_id);
        if ($request->isMethod('post')) {
            $newTitle = $request->input('title');
            if ($newTitle) {
                $category->title = $newTitle;
                $category->title_en = trim((string) $request->input('title_en'));
                $category->save();
            }

            return redirect()->route('miscellany.manage_miscellany_categories');
        }

        return view('miscellany.edit_category', [
            'event_categories' => MiscellanyCategory::orderByDesc('created_date')->get(),
        ]);
    }

    public function deleteCategory(int $category_id)
    {
        MiscellanyCategory::findOrFail($category_id)->delete();

        return redirect()->route('miscellany.manage_miscellany_categories');
    }

    private function attachFiles(Request $request, array &$data): void
    {
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('event_banners', 'public');
        }
        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('event_videos', 'public');
        }
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:250',
            'title_en' => 'nullable|string|max:250',
            'category_id' => 'required|exists:miscellany_categories,id',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image',
            'video' => 'nullable|file|mimetypes:video/mp4',
        ]);
    }
}
