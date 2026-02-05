<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Add this at the top

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function index()
    {
        // Fetch all products with their categories
        // We use paginate(10) so the page doesn't get too long!
        $products = Product::with('category')->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        // 2. Generate a random product code (e.g., PROD-ABC12)
        $validated['product_code'] = 'PROD-'.strtoupper(Str::random(5));

        // 3. Create the product
        \App\Models\Product::create($validated);

        // 4. Redirect back with success message
        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    public function destroy(\App\Models\Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    public function edit(\App\Models\Product $product)
    {
        $categories = \App\Models\Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, \App\Models\Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }
}
