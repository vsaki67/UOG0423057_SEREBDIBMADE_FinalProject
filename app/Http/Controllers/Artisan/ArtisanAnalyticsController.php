<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArtisanAnalyticsController extends Controller
{
    public function index()
    {
        $artisanId = auth()->id();

        // Total products
        $totalProducts = Product::where('artisan_id', $artisanId)->count();

        // Monthly sales (current month)
        $monthlySales = Order::where('artisan_id', $artisanId)
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        // Active customers
        $activeCustomers = Order::where('artisan_id', $artisanId)
            ->where('status', 'delivered')
            ->distinct('customer_id')
            ->count('customer_id');

        // Pending orders
        $pendingOrders = Order::where('artisan_id', $artisanId)
            ->where('status', 'pending')
            ->count();

        // Sales data for chart (last 6 months)
        $salesDataRaw = Order::select(
                DB::raw('DATE_TRUNC(\'month\', created_at) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('artisan_id', $artisanId)
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $salesLabels = [];
        $salesValues = [];
        foreach ($salesDataRaw as $row) {
            $salesLabels[] = Carbon::parse($row->month)->format('M'); // e.g., Feb, Mar
            $salesValues[] = $row->total;
        }

        $salesData = [
            'labels' => $salesLabels,
            'values' => $salesValues
        ];

        // Top products (by quantity sold)
        $productsDataRaw = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('products.artisan_id', $artisanId)
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $productsData = [
            'labels' => $productsDataRaw->pluck('product.name'),
            'values' => $productsDataRaw->pluck('total_sold')
        ];

        // Monthly report (last 6 months)
        $reportDataRaw = Order::select(
                DB::raw('DATE_TRUNC(\'month\', orders.created_at) as month'),
                DB::raw('SUM(order_items.quantity) as products_sold'),
                DB::raw('SUM(orders.total_amount) as revenue'),
                DB::raw('COUNT(DISTINCT orders.customer_id) as new_customers'),
                DB::raw('SUM(orders.total_amount * 0.7) as profit')
            )
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.artisan_id', $artisanId)
            ->where('orders.created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $reportData = $reportDataRaw->map(function($row){
            return [
                'month' => Carbon::parse($row->month)->format('F'),
                'products_sold' => $row->products_sold,
                'revenue' => $row->revenue,
                'new_customers' => $row->new_customers,
                'profit' => $row->profit
            ];
        })->toArray();

        $analyticsData = [
            'totalProducts' => $totalProducts,
            'monthlySales' => $monthlySales,
            'activeCustomers' => $activeCustomers,
            'pendingOrders' => $pendingOrders,
            'salesData' => $salesData,
            'productsData' => $productsData,
            'reportData' => $reportData
        ];

        return view('artisan.analytics', compact('analyticsData'));
    }

    public function export()
    {
        $artisanId = auth()->id();

        $reportDataRaw = Order::select(
                DB::raw('DATE_TRUNC(\'month\', orders.created_at) as month'),
                DB::raw('SUM(order_items.quantity) as products_sold'),
                DB::raw('SUM(orders.total_amount) as revenue'),
                DB::raw('COUNT(DISTINCT orders.customer_id) as new_customers'),
                DB::raw('SUM(orders.total_amount * 0.7) as profit')
            )
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.artisan_id', $artisanId)
            ->where('orders.created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $reportData = $reportDataRaw->map(function($row){
            return [
                'month' => Carbon::parse($row->month)->format('F'),
                'products_sold' => $row->products_sold,
                'revenue' => $row->revenue,
                'new_customers' => $row->new_customers,
                'profit' => $row->profit
            ];
        })->toArray();

        $pdf = Pdf::loadView('artisan.analytics-pdf', [
            'reportData' => $reportData
        ]);

        return $pdf->download('artisan_monthly_report.pdf');
    }
}
