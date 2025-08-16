@extends('layouts.DB_sidepanel')

@section('title', 'Sales Analytics')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header with Export Form -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">💰 Sales Analytics</h1>
            <p class="text-gray-500 mt-2">Analyze your sales data effectively</p>
        </div>
        <form method="GET" action="{{ route('admin.sales_export') }}" class="flex gap-2 items-center">
            <input type="date" name="start_date" class="border px-2 py-1 rounded text-sm" required 
                   value="{{ request('start_date', now()->subDays(30)->format('Y-m-d')) }}">
            <input type="date" name="end_date" class="border px-2 py-1 rounded text-sm" required
                   value="{{ request('end_date', now()->format('Y-m-d')) }}">
            <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded hover:bg-green-700 text-sm">
                <i class="fas fa-download mr-1"></i> Export Report
            </button>
        </form>
    </div>

    <!-- Summary Cards (Keep existing) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-money-bill-wave text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Revenue</p>
                    <p class="text-xl font-semibold text-gray-800">Rs.{{ number_format($totalSales, 2) }}</p>
                    @if(isset($salesComparison))
                        <p class="text-xs {{ $salesComparison >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $salesComparison >= 0 ? '↑' : '↓' }} {{ abs($salesComparison) }}% vs previous period
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Today's Revenue -->
        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-calendar-day text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Today's Revenue</p>
                    <p class="text-xl font-semibold text-gray-800">Rs.{{ number_format($todaySales, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-shopping-bag text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Orders</p>
                    <p class="text-xl font-semibold text-gray-800">{{ number_format($totalOrders) }}</p>
                </div>
            </div>
        </div>

        <!-- Avg. Order Value -->
        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Avg. Order Value</p>
                    <p class="text-xl font-semibold text-gray-800">Rs.{{ number_format($avgOrderValue, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <!-- Daily Sales Tab -->
        <div x-show="activeTab === 'daily'">
            <div class="px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800">Detailed Sales Report</h2>
                <p class="text-sm text-gray-500">{{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}</p>
            </div>
            
            @if($salesData->isEmpty())
                <div class="p-6 text-center text-gray-500">
                    No sales data available for the selected period.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                <!--<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items Sold</th>-->
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg. Value</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($salesData as $data)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($data->date)->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $data->orders_count }}
                                </td>
                                <!--<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $data->items_sold ?? 'N/A' }}
                                </td>-->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                    Rs.{{ number_format($data->total_sales, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Rs.{{ number_format($data->total_sales / max($data->orders_count, 1), 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Include AlpineJS for tabs functionality -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    [x-cloak] { display: none !important; }
    table {
        border-collapse: separate;
        border-spacing: 0;
    }
    th {
        position: sticky;
        top: 0;
        background-color: #f9fafb;
    }
    tr:last-child td {
        border-bottom-width: 0;
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('tabs', () => ({
            activeTab: 'daily'
        }))
    })
</script>
@endsection