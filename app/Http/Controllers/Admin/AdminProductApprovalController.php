<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductApprovalController extends Controller
{
    public function pending()
    {
        $products = Product::where('status', 'pending')->with('artisan')->get();
        return view('admin.products.pending', compact('products'));
    }

    public function approve(Product $product)
    {
        $product->update(['status' => 'approved']);
        
        // Notification logic here
        
        return redirect()->back()
            ->with('success', 'Product approved and published!');
    }

    public function reject(Product $product, Request $request)
    {
        $request->validate(['rejection_reason' => 'required|string']);
        
        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        // Notification logic here
        
        return redirect()->back()
            ->with('success', 'Product rejected with feedback sent to artisan.');
    }

    public function show(Product $product)
    {
        return view('admin.products.review', compact('product'));
    }
}