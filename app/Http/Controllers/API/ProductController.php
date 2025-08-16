<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all categories with their products (grouped)
     */
    public function index()
    {
        // Get categories with products that are in stock
        $categories = Category::with(['products' => function ($query) {
            $query->where('stock', '>', 0)
                ->orderBy('created_at', 'desc');
        }])->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get single product details
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Get products for a single category
     */
    public function byCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
}
