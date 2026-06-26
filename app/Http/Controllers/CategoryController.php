<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::orderBy('sort_order', 'asc')->latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($request->name);
        
        // Ensure slug is unique
        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'status' => $request->status,
            'is_active' => ($request->status === 'active'),
            'sort_order' => $request->sort_order,
            'description' => $request->description,
            'user_id' => auth()->id(),
            'created_by' => auth()->user()->name ?? 'admin',
            'updated_by' => auth()->user()->name ?? 'admin',
            'is_best_selling' => $request->has('is_best_selling'),
            'is_men' => $request->has('is_men'),
            'is_women' => $request->has('is_women'),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($request->name);
        
        // Ensure slug is unique, except for this category
        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'status' => $request->status,
            'is_active' => ($request->status === 'active'),
            'sort_order' => $request->sort_order,
            'description' => $request->description,
            'updated_by' => auth()->user()->name ?? 'admin',
            'is_best_selling' => $request->has('is_best_selling'),
            'is_men' => $request->has('is_men'),
            'is_women' => $request->has('is_women'),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // Delete category. Cascade will delete products if set, or we can handle it.
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
