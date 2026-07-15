<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $featured = Product::where('is_featured', true)->take(5)->get();
        $categories = Category::all();
        $products = Product::latest()->take(8)->get();
        $banners = Banner::where('is_active', true)->orderBy('sort')->orderBy('id')->get();

        return view('store.home', compact('featured', 'categories', 'products', 'banners'));
    }

    public function products(Request $request)
    {
        $query = Product::query()->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        $products = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('store.products', compact('products', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->latest()->paginate(9);
        $categories = Category::all();

        return view('store.products', compact('products', 'categories', 'category'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('store.show', compact('product', 'related'));
    }
}
