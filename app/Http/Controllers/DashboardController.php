<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Review; 

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return $this->adminDashboard();
        } elseif (Auth::user()->role === 'artisan') {
            return $this->artisanDashboard();
        }
        
        return redirect('/');
    }

    protected function adminDashboard()
    {
        // Get basic stats
        $stats = [
            'total_products' => Product::count(),
            'active_artisans' => User::where('role', 'artisan')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        // Recent customers for the preview table
        $recentCustomers = User::where('role', 'customer')
                            ->orderBy('created_at', 'desc')
                            ->withCount('customerOrders')
                            ->latest()
                            ->take(5)
                            ->get();

         //view('admin.dashboard', compact('stats', 'recentCustomers', /* other variables */));

        // Get top products with view count
        $topProducts = Product::with(['category', 'user'])
            ->selectRaw('products.*, (SELECT COUNT(*) FROM order_items WHERE order_items.product_id = products.id) as orders_count')
            ->orderBy('view_count', 'desc')
            ->limit(10)
            ->get();

        // Get pending order requests with product and customer info
        $orderRequests = Order::with(['products', 'customer'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'topProducts' => $topProducts,
            'orderRequests' => $orderRequests,
            'recentCustomers' => $recentCustomers,
        ]);
    }

    protected function artisanDashboard()
    {
        $user = Auth::user();
        
        $artisanStats = [
            'total_products' => $user->products()->count(),
            'monthly_orders' => Order::where('artisan_id', $user->id)
                                    ->whereMonth('created_at', now()->month)
                                    ->count(),
            'monthly_revenue' => Order::where('artisan_id', $user->id)
                                    ->whereMonth('created_at', now()->month)
                                    ->sum('total_amount'),
        ];

        $artisanProducts = $user->products()
            ->with('category')
            ->withCount('orders')
            ->latest()
            ->limit(6)
            ->get();

        $artisanOrders = $user->orders()
            ->with(['products', 'customer'])
            ->latest()
            ->limit(5)
            ->get();

        $topPerformingProducts = $user->products()
            ->withCount('orders')
            ->orderByDesc('orders_count')
            ->limit(3)
            ->get();

        $recentReviews = Review::whereHas('product', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['user', 'product'])
            ->latest()
            ->limit(3)
            ->get();

        return view('dashboard', [
            'artisanStats' => $artisanStats,
            'artisanProducts' => $artisanProducts,
            'artisanOrders' => $artisanOrders,
            'topPerformingProducts' => $topPerformingProducts,
            'recentReviews' => $recentReviews
        ]);
    }

}