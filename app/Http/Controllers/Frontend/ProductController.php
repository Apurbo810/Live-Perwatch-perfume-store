<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Gender filter
        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        // Price filter
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        if ($request->sort === 'low-high') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'high-low') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);

        return view('products.index', compact('products'));
    }

    public function show($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();

    $relatedProducts = Product::where('gender', $product->gender)
        ->where('id', '!=', $product->id)
        ->limit(4)
        ->get();

    return view('products.show', compact('product', 'relatedProducts'));
}

}
