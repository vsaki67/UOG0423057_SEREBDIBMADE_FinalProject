@extends('layouts.DB_sidepanel')

@section('title', 'Artisan Analytics')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Analytics</h1>
        <p class="text-gray-600">Your business at a glance</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Products</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ number_format($analyticsData['totalProducts']) }}</p>
                </div>
            </div>
        </div>

        <!-- Monthly Sales -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-medium text-gray-500">Monthly Sales</p>
                    <p class="text-2xl font-semibold text-gray-800">Rs.{{ number_format($analyticsData['monthlySales']) }}</p>
                </div>
            </div>
        </div>

        <!-- Active Customers -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-cyan-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Customers</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ number_format($analyticsData['activeCustomers']) }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-amber-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ number_format($analyticsData['pendingOrders']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Sales Overview -->
        <div class="bg-white rounded-xl shadow-md p-6 lg:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Sales Overview</h2>
            <div class="space-y-4">
                @php
                    $salesValues = is_array($analyticsData['salesData']['values']) 
                        ? $analyticsData['salesData']['values'] 
                        : $analyticsData['salesData']['values']->toArray();
                    $maxSalesValue = count($salesValues) > 0 ? max($salesValues) : 1;
                @endphp
                @foreach($analyticsData['salesData']['labels'] as $index => $label)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium">{{ $label }}</span>
                            <span class="text-sm">Rs. {{ number_format($salesValues[$index]) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div 
                                class="bg-blue-600 h-2.5 rounded-full" 
                                style="width: {{ $maxSalesValue > 0 ? ($salesValues[$index] / $maxSalesValue) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Top Products</h2>
            <div class="flex flex-wrap justify-center gap-6">
                @php
                    $productValues = is_array($analyticsData['productsData']['values']) 
                        ? $analyticsData['productsData']['values'] 
                        : $analyticsData['productsData']['values']->toArray();
                    $maxProductValue = count($productValues) > 0 ? max($productValues) : 1;
                @endphp
                @foreach($analyticsData['productsData']['labels'] as $index => $label)
                    @if($index < 3)
                    <div class="text-center">
                        <div class="relative w-20 h-20 mx-auto mb-2">
                            <svg class="w-full h-full" viewBox="0 0 36 36">
                                <!-- Background circle -->
                                <path
                                    d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="none"
                                    stroke="#eee"
                                    stroke-width="3"
                                />
                                <!-- Progress circle -->
                                <path
                                    d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="none"
                                    stroke="{{ ['#3b82f6', '#10b981', '#06b6d4'][$index] }}"
                                    stroke-width="3"
                                    stroke-dasharray="{{ $maxProductValue > 0 ? ($productValues[$index] / $maxProductValue) * 100 : 0 }}, 100"
                                />
                            </svg>
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-sm font-bold">
                                {{ $maxProductValue > 0 ? round(($productValues[$index] / $maxProductValue) * 100) : 0 }}%
                            </div>
                        </div>
                        <span class="text-xs font-medium">{{ $label }}</span>
                        <p class="text-xs text-gray-500">{{ $productValues[$index] }} sold</p>
                    </div>
                    @endif
                @endforeach
            </div>
            <div class="mt-6">
                <h3 class="text-sm font-medium text-gray-500 mb-2">All Products</h3>
                <ul class="space-y-2">
                    @foreach($analyticsData['productsData']['labels'] as $index => $label)
                        <li class="flex justify-between items-center">
                            <span class="text-sm">{{ $label }}</span>
                            <span class="text-sm font-medium">{{ $productValues[$index] }} sold</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Report Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Monthly Report</h2>
            <a href="{{ route('artisan.export') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                Export PDF
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products Sold</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">New Customers</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profit</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($analyticsData['reportData'] as $report)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $report['month'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $report['products_sold'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rs.{{ number_format($report['revenue']) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $report['new_customers'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rs.{{ number_format($report['profit']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection