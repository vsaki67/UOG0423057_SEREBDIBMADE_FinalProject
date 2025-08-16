<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtisanProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products()->withCount('orders')->latest()->paginate(10);
        $categories = Category::all();
        return view('artisan.products.index', compact('products', 'categories'));
    }

    public function edit(Product $product)
    {
        // Manual ownership check
        if (auth()->id() !== $product->artisan_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        // Automatically assigns to current user
        auth()->user()->products()->create($validated);

        return redirect()->route('artisan.products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function update(Request $request, Product $product)
    {
        // Manual ownership check
        if (auth()->id() !== $product->artisan_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('product_images', 'public');
        }

        $product->update($validated);

        return redirect()->route('artisan.products.index')
                        ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Manual ownership check
        if (auth()->id() !== $product->artisan_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('artisan.products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}