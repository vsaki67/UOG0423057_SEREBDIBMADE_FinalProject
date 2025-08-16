@extends('layouts.DB_sidepanel')

@section('title', 'Manage Orders')

@section('content')
<div class="container mx-auto px-4 py-8">

    <!-- Header Section -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">📋 Manage Customer Orders</h1>
            <p class="text-gray-500 mt-2">View, filter, and update customer orders</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="text-right">
                <div class="text-sm font-medium">{{ now()->format('l, F j, Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-6 flex space-x-2">
        <select name="status" class="border rounded px-2 py-1 text-sm">
            <option value="">All Statuses</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
            Filter
        </button>
    </form>

    <!-- Orders Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Orders</h3>
            <a href="{{ route('admin.orders.export') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50">
                Export PDF
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">#{{ $order->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->customer->name ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500">{{ $order->customer->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border rounded px-2 py-1 text-sm" onchange="submitStatusForm(this)">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>

                        
                        <td class="px-6 py-4 whitespace-nowrap">Rs.{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                            <button onclick="showOrderDetails({{ $order->id }})" class="text-indigo-600 hover:text-indigo-900">View</button>
                            <!--<form method="POST" action="{{ route('admin.orders.refund', $order->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900">Refund</button>
                            </form>-->
                            <form method="POST" action="{{ route('admin.orders.cancel', $order->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-900">Cancel</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-6 py-4 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="orderDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-3/4 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Order Details</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>
            <div id="orderDetailsContent">
                <!-- Content will be inserted here by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
    function showOrderDetails(orderId) {
        fetch(`/admin/orders/${orderId}/details`)
            .then(response => response.json())
            .then(data => {
                // Build HTML content from the JSON response
                const html = `
                    <div class="bg-white p-6 rounded-lg">
                        <h4 class="text-lg font-bold mb-4">Order #${data.id}</h4>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <h5 class="font-semibold">Customer Information</h5>
                                <p>${data.customer.name}</p>
                                <p>${data.customer.email}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold">Order Status</h5>
                                <p>${data.status}</p>
                                <p>${new Date(data.created_at).toLocaleDateString()}</p>
                            </div>
                        </div>
                        
                        <h5 class="font-semibold mb-2">Order Items</h5>
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left">Product</th>
                                    <th class="text-left">Quantity</th>
                                    <th class="text-left">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.items.map(item => `
                                    <tr>
                                        <td>${item.product.name}</td>
                                        <td>${item.quantity}</td>
                                        <td>Rs.${item.price.toLocaleString()}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                        
                        <div class="mt-4 text-right">
                            <p class="font-bold">Total: Rs.${data.total_amount.toLocaleString()}</p>
                        </div>
                    </div>
                `;
                
                document.getElementById('orderDetailsContent').innerHTML = html;
                document.getElementById('orderDetailsModal').classList.remove('hidden');
            });
    }
    function closeModal() {
        document.getElementById('orderDetailsModal').classList.add('hidden');
    }
    function submitStatusForm(select) {
        select.form.submit();
    }   
function submitStatusForm(selectElement) {
    selectElement.closest('form').submit();
}
     
</script>
@endsection
