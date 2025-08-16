@extends('layouts.DB_sidepanel')

@section('title', 'SERENDIBMADE - Dashboard')

@section('content')
<div class="flex h-screen bg-gray-50">
    <!-- Main Content -->
    <div class="flex flex-col flex-1 overflow-hidden">
        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <!-- Admin Dashboard Content -->
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Quick Stats -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-transform hover:scale-[1.02]">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Total Products</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $stats['total_products'] ?? '0' }}</p>
                                                <p class="text-xs text-gray-500 mt-1">Across all categories</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-transform hover:scale-[1.02]">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Active Artisans</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $stats['active_artisans'] ?? '0' }}</p>
                                                <p class="text-xs text-gray-500 mt-1">Registered on platform</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-transform hover:scale-[1.02]">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Total Customers</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $stats['total_customers'] ?? '0' }}</p>
                                                <p class="text-xs text-gray-500 mt-1">Registered on platform</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-transform hover:scale-[1.02]">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Total Orders</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $stats['total_orders'] ?? '0' }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{ $stats['pending_orders'] ?? '0' }} pending</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Analytics Section -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                <div class="bg-[#007D7D] px-6 py-4">
                                    <h2 class="text-xl font-semibold text-white">Product Analytics</h2>
                                </div>
                                <div class="p-6">
                                    <!-- Top Product Clicks -->
                                    <div class="mb-8">
                                        <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-[#007D7D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                            </svg>
                                             Products
                                        </h3>
                                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-100">
                                                        <tr>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Artisan</th>
                                                            <!--<th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>-->
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @forelse($topProducts as $product)
                                                            <tr class="hover:bg-gray-50">
                                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->name }}</td>
                                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $product->category->name ?? 'Uncategorized' }}</td>
                                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $product->artisan->name ?? 'Unknown' }}</td>
                                                                <!--<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $product->view_count }}</td>-->
                                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $product->orders_count }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="5" class="px-4 py-4 text-center text-sm text-gray-500">
                                                                    No product data available yet
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customers Section -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                <div class="bg-[#007D7D] px-6 py-4">
                                    <div class="flex justify-between items-center">
                                        <h2 class="text-xl font-semibold text-white">Customer Management</h2>
                                        <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-white hover:text-[#d1e0e0] transition-colors flex items-center">
                                            View All Customers
                                        </a>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                    <!--<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>-->
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                                    <!--<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>-->
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @forelse($recentCustomers as $customer)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <div class="flex items-center">
                                                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                                    <span class="text-gray-600">{{ substr($customer->name, 0, 2) }}</span>
                                                                </div>
                                                                <div class="ml-4">
                                                                    <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                                                    <div class="text-sm text-gray-500">Joined {{ $customer->created_at->format('M Y') }}</div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->email }}</td>
                                                        <!--<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->phone ?? 'N/A' }}</td>-->
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->customer_orders_count }}</td>
                                                        <!--<td class="px-6 py-4 whitespace-nowrap">
                                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $customer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        </td>-->
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                                            No customers found
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(Auth::user()->role === 'artisan')
                        <!-- Artisan Dashboard Content -->
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Performance Overview -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Total Products</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $artisanStats['total_products'] ?? '0' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Monthly Orders</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">{{ $artisanStats['monthly_orders'] ?? '0' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                    <div class="p-6">
                                        <div class="flex items-center">
                                            <div class="p-3 rounded-full bg-[#e6f2f2] text-[#007D7D]">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-lg font-medium text-gray-700">Monthly Revenue</h3>
                                                <p class="text-3xl font-bold text-[#007D7D]">Rs. {{ number_format($artisanStats['monthly_revenue'] ?? 0, 2) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- My Products Section -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                <div class="bg-[#007D7D] px-6 py-4">
                                    <div class="flex justify-between items-center">
                                        <h2 class="text-xl font-semibold text-white">My Products</h2>
                                        <!--<a href="{{ route('artisan.products.create') }}" class="text-sm font-medium text-white hover:text-[#d1e0e0] transition-colors flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Add New Product
                                        </a>-->
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                        @forelse($artisanProducts as $product)
                                            <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow flex flex-col h-full">
                                                <div class="h-64 bg-gray-100 flex items-center justify-center p-4">
                                                    @if($product->image_path)
                                                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-contain">
                                                    @else
                                                        <div class="text-gray-400">No Image</div>
                                                    @endif
                                                </div>
                                                <div class="p-4 flex-grow">
                                                    <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                                                    <div class="flex justify-between items-center mt-2">
                                                        <span class="text-sm text-gray-600">Rs. {{ number_format($product->price, 2) }}</span>
                                                        <span class="text-xs {{ $product->stock > 5 ? 'bg-[#e6f2f2] text-[#007D7D]' : 'bg-yellow-100 text-yellow-800' }} px-2 py-1 rounded-full">
                                                            {{ $product->stock > 5 ? 'In Stock' : 'Low Stock' }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-3 flex justify-between text-sm text-gray-500">
                                                        <!--<span>Views: {{ $product->views ?? 0 }}</span>-->
                                                        <span>Orders: {{ $product->orders_count ?? 0 }}</span>
                                                    </div>
                                                    <!--<div class="mt-3 flex space-x-2">
                                                        <a href="{{ route('artisan.products.edit', $product->id) }}" class="text-sm text-[#007D7D] hover:text-[#006666] transition-colors">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('artisan.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 transition-colors">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>-->
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-span-3 text-center py-8">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <h4 class="mt-2 text-sm font-medium text-gray-700">No products found</h4>
                                                <p class="mt-1 text-sm text-gray-500">Get started by adding your first product</p>
                                                <div class="mt-6">
                                                    <a href="{{ route('artisan.products.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[#007D7D] hover:bg-[#006666] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#007D7D]">
                                                        Add Product
                                                    </a>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Orders -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                <div class="bg-[#007D7D] px-6 py-4">
                                    <h2 class="text-xl font-semibold text-white">Recent Orders</h2>
                                </div>
                                <div class="p-6">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @forelse($artisanOrders as $order)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->customer ? $order->customer->name : 'N/A' }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            @foreach($order->products as $product)
                                                                {{ $product->name }} ({{ $product->pivot->quantity }})<br>
                                                            @endforeach
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">LKR {{ number_format($order->total_amount, 2) }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap">
                                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                                                   ($order->status === 'shipped' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                                {{ ucfirst($order->status) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('Y-m-d') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                                            No orders found
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4 flex justify-end">
                                        <a href="{{ route('artisan.orders.index') }}" class="text-sm font-medium text-[#007D7D] hover:text-[#006666] transition-colors">
                                            View All Orders →
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Performance -->
                            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                                <div class="bg-[#007D7D] px-6 py-4">
                                    <h2 class="text-xl font-semibold text-white">Product Performance</h2>
                                </div>
                                <div class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Top Performing Products -->
                                        <div>
                                            <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-[#007D7D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                                </svg>
                                                Top Performing Products
                                            </h3>
                                            <div class="space-y-4">
                                                @forelse($topPerformingProducts as $product)
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-100 overflow-hidden">
                                                            @if($product->image_path)
                                                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                                            @else
                                                                <div class="h-full w-full bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                                                            @endif
                                                        </div>
                                                        <div class="ml-4">
                                                            <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                                            <div class="flex items-center mt-1">
                                                                <div class="w-full bg-gray-200 rounded-full h-2">
                                                                    @php
                                                                        $maxOrders = $topPerformingProducts->max('orders_count');
                                                                        $width = $maxOrders > 0 ? ($product->orders_count / $maxOrders) * 100 : 0;
                                                                    @endphp
                                                                    <div class="bg-[#007D7D] h-2 rounded-full" style="width: {{ $width }}%"></div>
                                                                </div>
                                                                <span class="ml-2 text-xs font-medium text-gray-500">{{ $product->orders_count }} orders</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <p class="text-sm text-gray-500">No product performance data available</p>
                                                @endforelse
                                            </div>
                                        </div>

                                        <!-- Recent Reviews 
                                        <div>
                                            <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-[#007D7D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                </svg>
                                                Recent Reviews
                                            </h3>
                                            <div class="space-y-4">
                                                @forelse($recentReviews as $review)
                                                    <div class="border-b border-gray-200 pb-4">
                                                        <div class="flex items-center">
                                                            <div class="flex-shrink-0">
                                                                <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                                    <span class="text-gray-600">{{ substr($review->user->name, 0, 2) }}</span>
                                                                </div>
                                                            </div>
                                                            <div class="ml-3">
                                                                <p class="text-sm font-medium text-gray-900">{{ $review->user->name }}</p>
                                                                <div class="flex items-center">
                                                                    <div class="flex items-center">
                                                                        @for($i = 1; $i <= 5; $i++)
                                                                            @if($i <= $review->rating)
                                                                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292z"></path>
                                                                                </svg>
                                                                            @else
                                                                                <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292z"></path>
                                                                                </svg>
                                                                            @endif
                                                                        @endfor
                                                                    </div>
                                                                    <span class="ml-1 text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="mt-2 text-sm text-gray-600">"{{ $review->comment }}"</p>
                                                        <p class="mt-1 text-xs text-gray-500">For: {{ $review->product->name }}</p>
                                                    </div>
                                                @empty
                                                    <p class="text-sm text-gray-500">No recent reviews available</p>
                                                @endforelse
                                            </div>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </main>
    </div>
</div>
@endsection