<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function checkout($orderId = null)
    {
        if ($orderId) {
            $order = Order::with(['items.product', 'artisan'])
                        ->where('customer_id', Auth::id())
                        ->findOrFail($orderId);
            
            return view('checkout', [
                'order' => $order,
                'showConfirmation' => true
            ]);
        }

        $cart = Cart::with(['items.product.artisan'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('checkout', [
            'cart' => $cart,
            'subtotal' => $cart->items->sum(fn($i) => $i->product->price * $i->quantity),
            'showConfirmation' => false
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $cart = Cart::with(['items.product.artisan'])
                ->where('user_id', $user->id)
                ->firstOrFail();

            $request->validate([
                'contact_number' => 'required|string|max:20',
                'shipping_address' => 'required|string|max:500',
                'cardholder_name' => 'required|string|max:100',
                'card_number' => 'required|numeric|digits:16',
                'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2})$/'],
                'card_cvv' => 'required|numeric|digits:3',
                'fulfillment_method' => 'required|in:delivery,pickup'
            ]);

            $orders = [];
            $artisanGroups = $cart->items->groupBy('product.artisan_id');

            foreach ($artisanGroups as $artisanId => $items) {
                $orderData = [
                    'customer_id' => $user->id,
                    'artisan_id' => $artisanId,
                    'total_amount' => $items->sum(fn($i) => $i->product->price * $i->quantity),
                    'status' => 'pending',
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                    'fulfillment_method' => $request->fulfillment_method,
                    'shipping_address' => $request->shipping_address,
                    'contact_number' => $request->contact_number,
                    'payment_method' => 'credit_card',
                    'payment_details' => [
                        'card_last_four' => substr($request->card_number, -4),
                        'card_type' => $this->getCardType($request->card_number)
                    ]
                ];

                $order = Order::create($orderData);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price
                    ]);
                    
                    $item->product->decrement('stock', $item->quantity);
                }

                $orders[] = $order->load('items.product'); // Load relationships for response
            }

            $cart->items()->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'order_ids' => collect($orders)->pluck('id'),
                'order_data' => [
                    'id' => $orders[0]->id,
                    'total' => $orders[0]->total_amount,
                    'items' => $orders[0]->items->map(function($item) {
                        return [
                            'name' => $item->product->name,
                            'quantity' => $item->quantity,
                            'price' => $item->price
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return response()->json([
                'error' => 'Order processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getCardType($number)
    {
        $firstDigit = substr($number, 0, 1);
        return match($firstDigit) {
            '4' => 'visa',
            '5' => 'mastercard',
            '3' => 'amex',
            default => 'unknown'
        };
    }

    public function show($orderId)
    {
        $order = Order::with(['items.product', 'artisan'])
                    ->where('customer_id', Auth::id())
                    ->findOrFail($orderId);

        return view('orders.show', compact('order'));
    }
}