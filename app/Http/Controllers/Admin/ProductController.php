<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Check admin role for every method
    private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }
    }

    // Show all products
    public function index()
    {
        $products = Product::with(['category', 'artisan'])->paginate(10);
        return view('admin.products.pgindex', compact('products'));
    }
    /*public function index()
    {
        $this->checkAdmin();
        $products = Product::latest()->paginate(10);
        return view('admin.products.pgindex', compact('products'));
    }*/
        
    // Store new product
    public function store(Request $request)
    {
        $this->checkAdmin();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'artisan_id' => 'required|exists:users,id',
            'image' => 'required|image|max:2048',
        ]);

        $imagePath = $request->file('image')->store('product_images', 'public');

        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'artisan_id' => $validated['artisan_id'],
            'image_path' => $imagePath,
            //'artisan_id' => auth()->id(),
        ]);

        return redirect()->route('admin.products.pgindex')->with('success', 'Product added successfully!');
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $this->checkAdmin();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'artisan_id' => 'required|exists:users,id',
            'image' => 'nullable|image|max:2048',
        ]);

        /*if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image_path);
            $imagePath = $request->file('image')->store('product_images', 'public');
            $validated['image_path'] = $imagePath;
        }*/

        // Handle image update
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('product_images', 'public');
        }

        $product->update($validated);
        return redirect()->route('admin.products.pgindex')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $this->checkAdmin();

        // Delete associated image
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        return redirect()->route('admin.products.pgindex')->with('success', 'Product deleted successfully!');
    }

    // Show create product form
    public function create()
    {
        $this->checkAdmin();
        $categories = Category::all();  // Fetch categories from DB

        return view('admin.products.pgindex', compact('categories'));
    }

    // Show edit form
    /*public function edit(Product $product)
    {
        $this->checkAdmin();
        return view('admin.products.pgedit', compact('product'));
    }*/
        
}