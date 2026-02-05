<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index()
    {
        // withCount automatically adds a 'products_count' attribute to your categories
        $categories = \App\Models\Category::withCount('products')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:categories',
    ]);

    // Automatically generate a code from the name (e.g., "Phone" -> "CAT-PHONE")
    $categoryCode = 'CAT-' . strtoupper(str_replace(' ', '', $request->name));

    \App\Models\Category::create([
        'name' => $request->name,
        'category_code' => $categoryCode, // This fills the missing column!
    ]);

    return redirect()->route('categories.index')->with('success', 'Category created!');
}

    public function edit(\App\Models\Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, \App\Models\Category $category)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:categories,name,'.$category->id]);
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated!');
    }

    public function destroy(\App\Models\Category $category)
    {
        // Check if category has products before deleting (optional safety)
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category with active products!');
        }
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted!');
    }
}
