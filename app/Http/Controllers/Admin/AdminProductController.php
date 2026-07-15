<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.products.form', ['product' => null, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        $data['is_featured'] = $request->has('is_featured');
        $data['rating'] = $request->input('rating', 5);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable',
        ]);

        $data['is_featured'] = $request->has('is_featured');
        $data['rating'] = $request->input('rating', 5);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'type' => 'required|in:add,set',
            'amount' => 'required|integer',
        ]);

        if ($data['type'] === 'add') {
            $product->increment('stock', $data['amount']);
        } else {
            $product->update(['stock' => max(0, $data['amount'])]);
        }

        return back()->with('success', 'Stok diperbarui.');
    }
}
