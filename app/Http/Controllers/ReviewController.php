<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller
{
    // Show all reviews for a product
    public function index(Product $product)
    {
        $reviews = $product->reviews()->with('user')->get();
        return view('reviews.index', compact('product', 'reviews'));
    }

    // Store a new review
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $product->reviews()->create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review submitted!');
    }
}

