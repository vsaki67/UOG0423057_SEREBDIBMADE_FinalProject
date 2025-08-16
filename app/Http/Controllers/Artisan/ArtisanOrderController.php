<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order; 

class ArtisanOrderController extends Controller
{
    public function index(Request $request)
    {
        $artisanId = auth()->id(); // Get the logged-in artisan's ID
        
        $query = \App\Models\Order::with(['customer', 'products'])
            ->whereHas('products', function($q) use ($artisanId) {
                $q->where('artisan_id', $artisanId);
            });

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('artisan.orders.index', compact('orders'));
    }

    public function update(Request $request, $orderId)
    {
        // Validate incoming request
        $request->validate([
            'status' => 'required|string',
        ]);

        // Find the order
        $order = Order::findOrFail($orderId);

        // Update the order status
        $order->status = $request->status;
        $order->save();

        return redirect()->route('artisan.orders.index')->with('success', 'Order updated successfully.');
    }

}
