<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\OrderStatusHistory; 
use App\Models\Product;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Get KPIs
        $todayOrders = Order::whereDate('created_at', today())->count();
        $monthOrders = Order::whereMonth('created_at', now()->month)->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $averageOrderValue = Order::where('payment_status', 'paid')->avg('total_amount');

        // Filter and search for orders table
        $ordersQuery = Order::with(['customer', 'artisan', 'items.product'])
            ->when($request->search, function($q) use ($request) {
                $q->where('id', 'like', "%{$request->search}%")
                  ->orWhereHas('customer', function($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%")
                        ->orWhere('email', 'like', "%{$request->search}%");
                  });
            })
            ->when($request->status, function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->payment_status, function($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            })
            ->when($request->fulfillment_method, function($q) use ($request) {
                $q->where('fulfillment_method', $request->fulfillment_method);
            })
            ->when($request->date_range, function($q) use ($request) {
                $dates = explode(' - ', $request->date_range);
                $q->whereBetween('created_at', [Carbon::parse($dates[0]), Carbon::parse($dates[1])]);
            });

        $orders = $ordersQuery->latest()->paginate(25);

        // Get order details if viewing a specific order
        $order = null;
        if ($request->has('order_id')) {
            $order = Order::with(['customer', 'artisan', 'items.product', 'statusHistory'])
                        ->find($request->order_id);
        }

        // Analytics data
        $dailyOrders = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $weeklyOrders = Order::select(
                DB::raw('EXTRACT(YEAR FROM created_at) AS year'), 
                DB::raw('EXTRACT(WEEK FROM created_at) AS week'), 
                DB::raw('count(*) as count')
            )
            ->groupBy('year', 'week')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        $monthlyOrders = Order::select(
                DB::raw('EXTRACT(YEAR FROM created_at) AS year'), 
                DB::raw('EXTRACT(MONTH FROM created_at) AS month'), 
                DB::raw('count(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $topProducts = OrderItem::select('product_id', DB::raw('sum(quantity) as total'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $totalOrders = Order::count();
        $cancelledOrdersCount = Order::where('status', 'cancelled')->count();
        $cancellationRate = $totalOrders > 0 ? ($cancelledOrdersCount / $totalOrders) * 100 : 0;

        $fulfillmentTimes = Order::where('status', 'delivered')
            ->select(DB::raw('EXTRACT(EPOCH FROM (updated_at - created_at)) / 3600 AS hours'))
            ->get()
            ->pluck('hours');

        $avgFulfillmentTime = $fulfillmentTimes->avg();

        //dd($orders); // Add this line before the return
        // Debug dump
        //dd($orders->items());

        return view('admin.orders.index', compact(
            'orders',
            'todayOrders',
            'monthOrders',
            'pendingOrders',
            'shippedOrders',
            'cancelledOrders',
            'averageOrderValue',
            'order',
            'dailyOrders',
            'weeklyOrders',
            'monthlyOrders',
            'topProducts',
            'cancellationRate',
            'avgFulfillmentTime'
        ));
    }

    public function orderDetails(Order $order)
    {
        $order->load(['customer', 'items.product', 'statusHistory']);
        
        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'created_at' => $order->created_at,
            'total_amount' => $order->total_amount,
            'customer' => [
                'name' => $order->customer->name,
                'email' => $order->customer->email,
            ],
            'items' => $order->items->map(function($item) {
                return [
                    'product' => [
                        'name' => $item->product->name,
                    ],
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ];
            }),
        ]);
    }

    public function exportPDF()
    {
        $orders = Order::with(['customer', 'items.product'])->latest()->get();
        
        $pdf = Pdf::loadHTML('
            <!DOCTYPE html>
            <html>
            <head>
                <title>Orders Export</title>
                <style>
                    body { font-family: Arial, sans-serif; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                </style>
            </head>
            <body>
                <h1>Orders Report - '. now()->format('M d, Y') .'</h1>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        '. $orders->map(function($order) {
                            return '
                            <tr>
                                <td>#'. $order->id .'</td>
                                <td>'. ($order->customer->name ?? 'Guest') .'</td>
                                <td>'. $order->created_at->format('M d, Y') .'</td>
                                <td>'. ucfirst($order->status) .'</td>
                                <td>$'. number_format($order->total_amount, 2) .'</td>
                            </tr>
                            ';
                        })->implode('') .'
                    </tbody>
                </table>
            </body>
            </html>
        ');

        return $pdf->download('orders_'. now()->format('Y-m-d') .'.pdf');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        // Prevent invalid status transitions
        if ($order->status === 'cancelled' && $request->status !== 'cancelled') {
            return back()->with('error', 'Cancelled orders cannot be updated.');
        }

        if ($order->status === 'delivered' && !in_array($request->status, ['delivered', 'cancelled'])) {
            return back()->with('error', 'Delivered orders can only be cancelled.');
        }

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated.');
    }

    public function refund(Order $order)
    {
        // Can't refund unless order is paid
        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Only paid orders can be refunded.');
        }

        // Can't refund delivered orders without a return process
        if ($order->status === 'delivered') {
            return back()->with('error', 'Delivered orders must be returned before refund.');
        }

        // Process refund via payment gateway...
        
        // Update both statuses
        $order->update([
            'status' => 'cancelled',
            'payment_status' => 'refunded'
        ]);

        return back()->with('success', 'Order cancelled and refund processed.');
    }

    public function cancel(Order $order)
    {
        // Can't cancel already shipped/delivered orders
        if (in_array($order->status, ['shipped', 'delivered'])) {
            return back()->with('error', 'Shipped or delivered orders cannot be cancelled.');
        }

        // If order was paid, we should refund
        if ($order->payment_status === 'paid') {
            // Process refund first
            $order->payment_status = 'refunded';
        }

        $order->status = 'cancelled';
        $order->save();

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function return(Order $order)
    {
        // Only delivered orders can be returned
        if ($order->status !== 'delivered') {
            return back()->with('error', 'Only delivered orders can be returned.');
        }

        // Only paid orders can be returned
        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Only paid orders can be returned.');
        }

        // Process return...
        
        $order->update([
            'status' => 'returned',
            'payment_status' => 'refunded'
        ]);

        return back()->with('success', 'Return processed and refund initiated.');
    }
}
