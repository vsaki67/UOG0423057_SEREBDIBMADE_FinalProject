@extends('layouts.app')

@section('title', 'SerendibMade - Shopping Cart')

@section('content')
<div class="bg-gray-100 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center text-teal-700 mb-8">🛒 Your Shopping Cart</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Main Content Column -->
            <div class="lg:col-span-3 space-y-6">
                @if($cart->items->isEmpty())
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <p class="text-gray-600 mb-4">Your cart is currently empty.</p>
                        <a href="{{ route('home') }}" class="inline-block bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition">
                            Continue Shopping
                        </a>
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($cart->items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-16 w-16">
                                                    @if($item->product->image_path)
                                                        @if(file_exists(public_path('storage/' . $item->product->image_path)))
                                                            <img class="h-16 w-16 object-cover rounded" src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}">
                                                        @elseif(file_exists(public_path('Images_used/ProductPage_images/' . basename($item->product->image_path))))
                                                            <img class="h-16 w-16 object-cover rounded" src="{{ asset('Images_used/ProductPage_images/' . basename($item->product->image_path)) }}" alt="{{ $item->product->name }}">
                                                        @else
                                                            <img class="h-16 w-16 object-cover rounded" src="{{ asset('Images_used/placeholder.jpg') }}" alt="Placeholder">
                                                        @endif
                                                    @else
                                                        <img class="h-16 w-16 object-cover rounded" src="{{ asset('Images_used/placeholder.jpg') }}" alt="Placeholder">
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $item->product->category->name ?? 'Uncategorized' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Rs {{ number_format($item->product->price, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}"
                                                    class="w-20 text-center border rounded py-1 px-2">
                                                <button type="submit" class="ml-2 text-teal-600 hover:text-teal-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Rs {{ number_format($item->product->price * $item->quantity, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if(!$cart->items->isEmpty())
                    <!-- Cart Summary -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-bold mb-4">Order Summary</h2>
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rs {{ number_format($cart->items->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span class="text-teal-700">Rs {{ number_format($cart->items->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span>
                            </div>
                        </div>
                        <button onclick="openCheckoutModal()" class="w-full bg-teal-600 text-white py-3 rounded-lg hover:bg-teal-700 transition">Proceed to Checkout</button>
                    </div>
                    @endif
                @endif
            </div>

            <!-- Sidebar Column (Always visible) -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Past Orders Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-bold mb-4">Your Past Orders</h2>
                    @if($pastOrders->isEmpty())
                        <p class="text-gray-500">No past orders found.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach($pastOrders as $order)
                                <li class="border-b pb-3">
                                    <div class="flex justify-between text-sm">
                                        <span class="font-medium">Order #{{ $order->id }}</span>
                                        <span class="text-teal-600">Rs {{ number_format($order->items->sum(fn($i) => $i->price * $i->quantity), 2) }}</span>
                                    </div>
                                    <div class="text-gray-500 text-xs mb-1">Placed on {{ $order->created_at->format('d M Y') }}</div>
                                    <div class="flex items-center text-xs">
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="inline-block w-2 h-2 rounded-full bg-yellow-500 mr-1"></span>
                                                <span class="text-yellow-600">Processing</span>
                                                @break
                                            @case('shipped')
                                                <span class="inline-block w-2 h-2 rounded-full bg-blue-500 mr-1"></span>
                                                <span class="text-blue-600">Shipped</span>
                                                @break
                                            @case('delivered')
                                                <span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-1"></span>
                                                <span class="text-green-600">Delivered</span>
                                                @break
                                            @case('cancelled')
                                                <span class="inline-block w-2 h-2 rounded-full bg-red-500 mr-1"></span>
                                                <span class="text-red-600">Cancelled</span>
                                                @break
                                            @default
                                                <span class="inline-block w-2 h-2 rounded-full bg-gray-500 mr-1"></span>
                                                <span class="text-gray-600">Processing</span>
                                        @endswitch
                                    </div>
                                    @if($order->status === 'shipped' && $order->tracking_number)
                                        <div class="mt-1 text-xs">
                                            <span class="text-gray-500">Tracking #:</span>
                                            <span class="font-medium">{{ $order->tracking_number }}</span>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkout-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Checkout</h3>
            <button onclick="closeCheckoutModal()" class="text-gray-500 hover:text-gray-700">
                ✕
            </button>
        </div>
        
        <!-- Order Summary -->
        <div class="mb-6">
            @foreach($cart->items as $item)
            <div class="flex justify-between py-2 border-b">
                <div>
                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <div class="text-sm text-gray-500">By {{ $item->product->artisan->name }}</div>
                </div>
                <span>Rs {{ number_format($item->product->price * $item->quantity, 2) }}</span>
            </div>
            @endforeach
            <div class="flex justify-between font-bold mt-4">
                <span>Total:</span>
                <span>Rs {{ number_format($cart->items->sum(function($i) { return $i->product->price * $i->quantity; }), 2) }}</span>
            </div>
        </div>

        <!-- Multi-step Form -->
        <form id="checkout-form" action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <!-- Step 1: Customer Information -->
            <div id="customer-info-step" class="space-y-4">
                <h4 class="font-semibold text-lg mb-2">Shipping Details</h4>
                <div>
                    <label class="block mb-1">Full Name</label>
                    <input type="text" name="customer_name" required 
                        value="{{ Auth::user()->name }}" 
                        class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block mb-1">Contact Number</label>
                    <input type="tel" name="contact_number" required 
                        class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block mb-1">Shipping Address</label>
                    <textarea name="shipping_address" required class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block mb-1">Fulfillment Method</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="fulfillment_method" value="delivery" checked class="mr-2 focus:ring-teal-500">
                            Delivery
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="fulfillment_method" value="pickup" class="mr-2 focus:ring-teal-500">
                            Pickup
                        </label>
                    </div>
                </div>
                <button type="button" onclick="showPaymentStep()" 
                        class="w-full bg-teal-600 text-white py-3 rounded-lg mt-4 hover:bg-teal-700 transition focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                    Continue to Payment
                </button>
            </div>

            <!-- Step 2: Payment Information -->
            <div id="payment-step" class="space-y-4 hidden">
                <div class="flex items-center mb-4">
                    <button type="button" onclick="showCustomerStep()" class="text-teal-600 hover:text-teal-800 mr-2">
                        ← Back
                    </button>
                    <h4 class="font-semibold text-lg">Payment Details</h4>
                </div>
                <div>
                    <label class="block mb-1">Cardholder Name</label>
                    <input type="text" name="cardholder_name" required 
                        value="{{ Auth::user()->name }}"
                        class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block mb-1">Card Number</label>
                    <input type="text" name="card_number" required 
                        pattern="\d{16}" 
                        placeholder="1234123412341234"
                        class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Expiry Date</label>
                        <input type="text" name="card_expiry" required 
                            pattern="(0[1-9]|1[0-2])\/?([0-9]{2})" 
                            placeholder="MM/YY"
                            class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                    </div>
                    <div>
                        <label class="block mb-1">CVV</label>
                        <input type="text" name="card_cvv" required 
                            pattern="\d{3}" 
                            placeholder="123"
                            class="w-full p-2 border rounded focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                    </div>
                </div>
                <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg mt-6 hover:bg-teal-700 transition focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                    Pay & Place Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show/hide modal functions
    function openCheckoutModal() {
        document.getElementById('checkout-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    
    function closeCheckoutModal() {
        document.getElementById('checkout-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Step navigation
    function showPaymentStep() {
        const customerName = document.querySelector('input[name="customer_name"]').value;
        const contactNumber = document.querySelector('input[name="contact_number"]').value;
        const shippingAddress = document.querySelector('textarea[name="shipping_address"]').value;
        const fulfillmentMethod = document.querySelector('input[name="fulfillment_method"]:checked')?.value;
        
        if (!customerName || !contactNumber || !shippingAddress || !fulfillmentMethod) {
            alert('Please fill all required fields including fulfillment method');
            return;
        }
        
        document.getElementById('customer-info-step').classList.add('hidden');
        document.getElementById('payment-step').classList.remove('hidden');
    }

    function showCustomerStep() {
        document.getElementById('payment-step').classList.add('hidden');
        document.getElementById('customer-info-step').classList.remove('hidden');
    }

    // Form submission
    document.getElementById('checkout-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = this;
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        
        // Show loading state
        submitButton.disabled = true;
        submitButton.innerHTML = `
            <svg class="animate-spin h-5 w-5 text-white mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Processing Payment...
        `;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok) throw new Error(data.error || 'Payment failed');

            // Render confirmation directly in modal
            document.getElementById('checkout-modal').innerHTML = `
                <div class="bg-white rounded-lg w-full max-w-md p-6">
                    <h3 class="text-xl font-bold mb-4">Order Confirmed!</h3>
                    <p class="mb-4">Order #${data.order_ids[0]}</p>
                    <div class="mb-4">
                        ${data.order_data.items.map(item => `
                            <div class="flex justify-between py-2 border-b">
                                <span>${item.name} × ${item.quantity}</span>
                                <span>Rs ${(item.price * item.quantity).toFixed(2)}</span>
                            </div>
                        `).join('')}
                    </div>
                    <div class="flex justify-between font-bold mt-4">
                        <span>Total:</span>
                        <span>Rs ${data.order_data.total.toFixed(2)}</span>
                    </div>
                    <button onclick="closeCheckoutModal()" 
                            class="w-full bg-teal-600 text-white py-3 rounded-lg mt-6 hover:bg-teal-700 transition">
                        Continue Shopping
                    </button>
                </div>
            `;
        } catch (error) {
            alert(error.message);
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    });
</script>
@endsection