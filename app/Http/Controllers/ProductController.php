<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.list', [
            'products' => Product::orderBy('order')->orderByDesc('id')->paginate(24),
        ]);
    }

    public function show(string $slug)
    {
        return view('products.details', [
            'product' => Product::where('slug', $slug)->firstOrFail(),
        ]);
    }

    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $this->validateProduct($request);
            $data['user_id'] = Auth::id();
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('product_images', 'public');
            }
            Product::create($data);

            return redirect()->route('products.my_products')->with('success', 'Producto creado correctamente');
        }

        return view('products.add');
    }

    public function editOrUpdate(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        if (Auth::id() !== $product->user_id) {
            return redirect()->route('products.product_list');
        }

        if ($request->isMethod('post')) {
            $data = $this->validateProduct($request);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('product_images', 'public');
            }
            $product->update($data);

            return redirect()->route('products.product_list')->with('success', 'Producto actualizado correctamente');
        }

        return view('products.update', ['product' => $product]);
    }

    public function mine(Request $request)
    {
        if ($delete = $request->query('delete')) {
            $product = Product::findOrFail($delete);
            if (Auth::id() !== $product->user_id) {
                return redirect()->route('core.home');
            }
            $product->delete();

            return redirect()->route('products.my_products')->with('success', 'Tu producto ha sido eliminado!');
        }

        return view('products.mine', [
            'products' => Auth::user()->products()->orderBy('order')->orderByDesc('id')->get(),
        ]);
    }

    public function reorder(Request $request)
    {
        $ids = array_filter(explode(',', (string) $request->input('order', '')));
        foreach (array_values($ids) as $index => $id) {
            Product::where('id', $id)->where('user_id', Auth::id())->update(['order' => $index]);
        }

        return response()->json(['ok' => true, 'count' => count($ids)]);
    }

    public function updateHero(Request $request)
    {
        $s = SiteSettings::current();
        if ($request->hasFile('products_hero_image')) {
            $s->products_hero_image = $request->file('products_hero_image')->store('site', 'public');
        }
        $s->products_hero_text = $request->input('products_hero_text', '');
        $s->products_hero_text_en = $request->input('products_hero_text_en', '');
        if ($request->hasFile('products_hero2_image')) {
            $s->products_hero2_image = $request->file('products_hero2_image')->store('site', 'public');
        }
        $s->products_hero2_text = $request->input('products_hero2_text', '');
        $s->products_hero2_text_en = $request->input('products_hero2_text_en', '');
        $s->save();

        return redirect()->route('products.my_products')->with('success', 'Hero de productos actualizado');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:250',
            'title_en' => 'nullable|string|max:250',
            'image' => 'nullable|image',
            'size' => 'nullable|string|max:150',
            'technique' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);
    }
}
