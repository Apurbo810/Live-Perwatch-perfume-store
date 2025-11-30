<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'gender'      => 'nullable|string',
            'description' => 'nullable',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($request->name);

        // Save gender
        $validated['gender'] = $request->gender;

        // Save image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Create product
        Product::create($validated);

        return redirect('/admin/products')->with('success', 'Product added successfully!');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'gender'      => 'nullable|string',
            'description' => 'nullable',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Update slug
        $validated['slug'] = Str::slug($request->name);

        // Update gender
        $validated['gender'] = $request->gender;

        // Update image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect('/admin/products')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('storage/' . $product->image))) {
            unlink(public_path('storage/' . $product->image));
        }

        $product->delete();

        return redirect('/admin/products')->with('success', 'Product deleted successfully!');
    }
}
