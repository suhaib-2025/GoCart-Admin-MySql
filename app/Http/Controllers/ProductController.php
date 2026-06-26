<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'inventory']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhereHas('category', function($catQuery) use ($search) {
                      $catQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Category filter functionality
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Status filter (active/inactive)
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Paginate products
        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = \App\Models\Category::active()->get();

        return view('inventory.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = \App\Models\Category::active()->get();
        return view('inventory.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ]);

        $data = $request->except(['images', 'quantity', 'low_stock_threshold']);
        $data['is_active'] = $request->has('is_active');
        $data['brand'] = $request->brand ?? 'Tech Pro';
        $data['unit'] = $request->unit ?? 'pcs';

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $index . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images'), $imageName);
                $uploadedImages[] = 'assets/images/' . $imageName;
            }
        }

        if (!empty($uploadedImages)) {
            $data['image_path'] = $uploadedImages[0];
        } else {
            $data['image_path'] = 'assets/images/product-1.png';
        }

        $product = Product::create($data);

        $quantity = $request->input('quantity', 0);
        $threshold = $request->input('low_stock_threshold', 5);
        if (is_null($threshold) || $threshold === '') {
            $threshold = 5;
        }

        $stockStatus = 'in_stock';
        if ($quantity == 0) {
            $stockStatus = 'out_of_stock';
        } elseif ($quantity <= $threshold) {
            $stockStatus = 'low_stock';
        }

        $product->inventory()->create([
            'quantity' => $quantity,
            'low_stock_threshold' => $threshold,
            'reserved_quantity' => 0,
            'stock_status' => $stockStatus,
            'last_stock_update_at' => now(),
        ]);

        foreach ($uploadedImages as $path) {
            $product->images()->create([
                'image_path' => $path,
            ]);
        }

        return redirect()->route('inventory.index')->with('success', 'Product added successfully with ' . count($uploadedImages) . ' images.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = \App\Models\Category::active()->get();
        return view('inventory.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku,' . $product->id],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['exists:product_images,id'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ]);

        $data = $request->except(['images', 'delete_images', 'quantity', 'low_stock_threshold']);
        $data['is_active'] = $request->has('is_active');
        $data['brand'] = $request->brand ?? 'Tech Pro';
        $data['unit'] = $request->unit ?? 'pcs';

        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $pi = \App\Models\ProductImage::find($imageId);
                if ($pi && $pi->product_id == $product->id) {
                    if (file_exists(public_path($pi->image_path)) && !Str::contains($pi->image_path, 'product-')) {
                        @unlink(public_path($pi->image_path));
                    }
                    $pi->delete();
                }
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $index . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images'), $imageName);
                $path = 'assets/images/' . $imageName;
                
                $product->images()->create([
                    'image_path' => $path,
                ]);
            }
        }

        $firstImage = $product->images()->first();
        if ($firstImage) {
            $data['image_path'] = $firstImage->image_path;
        } else {
            $data['image_path'] = 'assets/images/product-1.png';
        }

        $product->update($data);

        $quantity = $request->input('quantity', 0);
        $threshold = $request->input('low_stock_threshold', 5);
        if (is_null($threshold) || $threshold === '') {
            $threshold = 5;
        }

        $stockStatus = 'in_stock';
        if ($quantity == 0) {
            $stockStatus = 'out_of_stock';
        } elseif ($quantity <= $threshold) {
            $stockStatus = 'low_stock';
        }

        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity' => $quantity,
                'low_stock_threshold' => $threshold,
                'stock_status' => $stockStatus,
                'last_stock_update_at' => now(),
            ]
        );

        return redirect()->route('inventory.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        foreach ($product->images as $pi) {
            if (file_exists(public_path($pi->image_path)) && !Str::contains($pi->image_path, 'product-')) {
                @unlink(public_path($pi->image_path));
            }
        }

        $product->delete();

        return redirect()->route('inventory.index')->with('success', 'Product deleted successfully.');
    }
}
