<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with(['items.product.category', 'items.product.artisan'])
                    ->where('user_id', Auth::id())
                    ->first();

        if (!$cart) {
            $cart = new Cart(['user_id' => Auth::id()]);
            $cart->items = collect();
        }

        // Fetch past orders
        $pastOrders = Order::with('items.product')
                    ->where('customer_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();


        return view('cart', compact('cart', 'pastOrders'));
    }

    public function add(Product $product, Request $request)
    {
        $maxQuantity = $product->stock ?? 100; // Changed from stock_quantity to stock
        
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($maxQuantity) {
                    if ($value > $maxQuantity) {
                        $fail('Cannot add more than available stock');
                    }
                }
            ]
        ]);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $validated['quantity'];
            if ($newQuantity > $maxQuantity) {
                return response()->json([
                    'error' => 'Cannot add more than available stock'
                ], 422);
            }
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity']
            ]);
        }

        return response()->json([
            'success' => true,
            'product_name' => $product->name
        ]);
    }

    public function remove(CartItem $item)
    {
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();
        return back()->with('success', 'Item removed from cart');
    }

    public function update(CartItem $item, Request $request)
    {
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $maxQuantity = $item->product->stock_quantity ?? 100;
        
        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($maxQuantity) {
                    if ($value > $maxQuantity) {
                        $fail('Cannot add more than available stock');
                    }
                }
            ]
        ]);

        $item->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated');
    }
}