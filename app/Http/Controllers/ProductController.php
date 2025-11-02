<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $category = $request->input('category');

        $products = Product::where('active', true)
            ->when($q, fn($qbuilder) => $qbuilder->where('title', 'like', "%{$q}%"))
            ->when($category, fn($qb) => $qb->whereHas('category', fn($q2) => $q2->where('slug', $category)))
            ->paginate(12);

        $categories = Category::all();

        return view('products.index', compact('products', 'categories', 'q', 'category'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('products.show', compact('product'));
    }
}
