@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-emerald-700 mb-8">Your Wishlist</h2>

        @if(empty($wishlistItems) || (is_object($wishlistItems) && $wishlistItems->isEmpty()))
            <div class="text-center py-12">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Your wishlist is empty</h3>
                <p class="mt-1 text-gray-500">Start adding items to your wishlist from our products page.</p>
                <div class="mt-6">
                    <a href="/productpg" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        Browse Products
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto bg-white shadow-md rounded-xl">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-emerald-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($wishlistItems as $item)
                        @php
                            $imagePath = $item->product->image_path ? 
                                (file_exists(public_path('storage/' . $item->product->image_path)) ? 
                                    asset('storage/' . $item->product->image_path) : 
                                    (file_exists(public_path('Images_used/ProductPage_images/' . basename($item->product->image_path))) ? 
                                        asset('Images_used/ProductPage_images/' . basename($item->product->image_path)) : 
                                        asset('Images_used/placeholder.jpg'))) : 
                                asset('Images_used/placeholder.jpg');
                        @endphp
                        <tr class="wishlist-item" data-id="{{ $item->product->id }}">
                            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-4">
                                <img src="{{ $imagePath }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-lg">
                                <span class="text-gray-800 font-medium">{{ $item->product->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-emerald-600 font-medium">Rs {{ number_format($item->product->price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                                <form action="{{ route('cart.add', $item->product) }}" method="POST" class="add-to-cart-form flex-grow">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Add to Cart
                                    </button>
                                </form>
                                <button class="remove-from-wishlist text-red-500 hover:text-red-700 transition flex items-center justify-center px-3 border border-red-200 rounded-lg hover:bg-red-50"
                                    data-id="{{ $item->product->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-12">
                <a href="/productpg" class="inline-block bg-white text-emerald-600 border border-emerald-600 px-6 py-3 rounded-xl hover:bg-emerald-50 transition font-medium">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Cart Notification Element -->
<div id="cart-notification" class="hidden fixed bottom-5 right-5 bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-50">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    <span id="notification-message">Item added to cart</span>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Remove item from wishlist
        document.querySelectorAll('.remove-from-wishlist').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                const itemElement = this.closest('.wishlist-item');

                fetch(`/wishlist/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        itemElement.remove();
                        if(document.querySelectorAll('.wishlist-item').length === 0){
                            location.reload();
                        }
                    }
                });
            });
        });

        // Add to cart from wishlist
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.innerHTML;
                submitButton.disabled = true;
                submitButton.innerHTML = 'Adding...';

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    if(!response.ok) throw new Error(data.message || 'Failed');
                    showCartNotification(data.message || 'Item added to cart');
                } catch(err) {
                    alert(err.message || 'Error adding to cart');
                } finally {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                }
            });
        });

        function showCartNotification(message){
            const notification = document.getElementById('cart-notification');
            document.getElementById('notification-message').textContent = message;
            notification.classList.remove('hidden');
            setTimeout(()=> notification.classList.add('hidden'), 3000);
        }
    });
</script>
@endsection
