<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\DB;

class SalesAnalyticsController extends Controller
{
    public function index()
    {
        // Calculate date range (last 30 days)
        $endDate = now();
        $startDate = now()->subDays(30);

        // Get sales data grouped by date
        $salesData = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders_count, SUM(total_amount) as total_sales')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Summary statistics
        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');
        $todaySales = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $totalOrders = Order::where('payment_status', 'paid')->count();
        $totalItemsSold = Order::where('payment_status', 'paid')
            ->with('items')
            ->get()
            ->sum(function($order) {
                return $order->items->sum('quantity');
            });
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Previous period comparison
        $previousStart = $startDate->copy()->subDays(30);
        $previousEnd = $endDate->copy()->subDays(30);
        $previousSales = Order::whereBetween('created_at', [$previousStart, $previousEnd])
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $salesComparison = $previousSales > 0 ? 
            (($totalSales - $previousSales) / $previousSales) * 100 : 0;

        return view('admin.sales_analytics', [
            'salesData' => $salesData,
            'totalSales' => $totalSales,
            'todaySales' => $todaySales,
            'totalOrders' => $totalOrders,
            'totalItemsSold' => $totalItemsSold,
            'avgOrderValue' => $avgOrderValue,
            'salesComparison' => $salesComparison,
            'startDate' => $startDate,     // <-- pass it here
            'endDate' => $endDate, 
        ]);
    }
    
    public function export(Request $request)
    {
        // Validate dates
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Fetch sales data for PDF
        $salesData = Order::whereBetween('created_at', [$request->start_date, $request->end_date])
            ->where('payment_status', 'paid')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Calculate totals
        $totalRevenue = $salesData->sum('revenue');
        $totalSales = $totalRevenue; // Reuse for PDF
        $todaySales = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $totalOrders = Order::whereBetween('created_at', [$request->start_date, $request->end_date])
            ->where('payment_status', 'paid')
            ->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Generate HTML for PDF
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <title>Sales Report | '.$request->start_date.' to '.$request->end_date.'</title>
            <style>
                body { font-family: Arial; margin: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .total-row { font-weight: bold; }
            </style>
        </head>
        <body>
            <h2>Sales Report ('.$request->start_date.' to '.$request->end_date.')</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Value (Rs.)</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($salesData as $sale) {
            $html .= '<tr>
                        <td>'.$sale->date.'</td>
                        <td>Sales Revenue</td>
                        <td>'.number_format($sale->revenue, 2).'</td>
                    </tr>';
        }

        $html .= '<tr class="total-row">
                    <td colspan="2">TOTAL</td>
                    <td>'.number_format($totalRevenue, 2).'</td>
                </tr>
                </tbody>
            </table>
        </body>
        </html>';

        // Generate PDF
        $pdf = PDF::loadHTML($html);
        return $pdf->download("sales_report_{$request->start_date}_to_{$request->end_date}.pdf");
    }

}
