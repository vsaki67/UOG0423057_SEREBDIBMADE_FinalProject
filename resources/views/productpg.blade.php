@extends('layouts.app')

@section('title', 'SerendibMade - Products')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Raleway:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* Custom styles */
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .section-title {
            font-family: 'Cinzel Decorative', serif;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 2px;
            bottom: -8px;
            left: 25%;
            background: linear-gradient(to right, transparent, #5E3023, transparent);
        }
        
        .product-image-container {
            position: relative;
            overflow: hidden;
            height: 0;
            padding-bottom: 100%;
        }
        
        .product-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        /* Cart notification */
        #cart-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007D7D;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: all 0.3s ease;
            display: none;
            align-items: center;
            gap: 10px;
            opacity: 0;
        }
        
        #cart-notification.show {
            display: flex;
            opacity: 1;
        }

        /* Wishlist notification */
        #wishlist-notification {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: #5E3023;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: all 0.3s ease;
            display: none;
            align-items: center;
            gap: 10px;
            opacity: 0;
        }
        
        #wishlist-notification.show {
            display: flex;
            opacity: 1;
        }

        .add-to-cart-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>

    <!-- Cart Notification Element -->
    <div id="cart-notification" class="hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span id="notification-message">Item added to cart</span>
    </div>

    <!-- Wishlist Notification Element -->
    <div id="wishlist-notification" class="hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span id="wishlist-notification-message">Item added to wishlist</span>
    </div>

    @foreach($categories as $category)
        <section id="{{ Str::slug($category->name) }}" class="py-16 {{ $loop->odd ? 'bg-[#F9F5F0]' : 'bg-white' }}">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="section-title text-3xl md:text-4xl font-bold text-[#5E3023]">{{ $category->name }}</h2>
                </div>
                
                @if($category->products->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($category->products as $product)
                            <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden">
                                <div class="relative">
                                    <div class="product-image-container">
                                        @if($product->image_path)
                                            @if(file_exists(public_path('storage/' . $product->image_path)))
                                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product-image">
                                            @elseif(file_exists(public_path('Images_used/ProductPage_images/' . basename($product->image_path))))
                                                <img src="{{ asset('Images_used/ProductPage_images/' . basename($product->image_path)) }}" alt="{{ $product->name }}" class="product-image">
                                            @else
                                                <img src="{{ asset('Images_used/placeholder.jpg') }}" alt="Placeholder" class="product-image">
                                            @endif
                                        @else
                                            <img src="{{ asset('Images_used/placeholder.jpg') }}" alt="Placeholder" class="product-image">
                                        @endif
                                    </div>
                                    <div class="absolute top-4 right-4">
                                        <button class="wishlist-btn p-2 bg-white rounded-full shadow-md hover:bg-[#FFCC00] transition-colors"
                                            data-id="{{ $product->id }}"
                                            data-in-wishlist="{{ $product->isInWishlist() ? 'true' : 'false' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $product->isInWishlist() ? 'text-red-500 fill-current' : 'text-gray-400' }}" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </button>
                                    </div>
                                    @if($product->is_new)
                                        <span class="product-badge bg-[#663399] text-white">NEW</span>
                                    @endif
                                </div>
                                <div class="p-6">
                                    @if($product->rating)
                                        <div class="flex items-center mb-1">
                                            <div class="flex text-[#FFCC00]">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($product->rating))
                                                        ★
                                                    @elseif($i - 0.5 <= $product->rating)
                                                        ☆
                                                    @else
                                                        ★
                                                    @endif
                                                @endfor
                                            </div>
                                            @if($product->review_count)
                                                <span class="text-xs text-gray-500 ml-1">({{ $product->review_count }})</span>
                                            @endif
                                        </div>
                                    @endif
                                    <h4 class="text-xl font-semibold text-[#5E3023] mb-2">{{ $product->name }}</h4>
                                    <p class="text-gray-600 text-sm mb-4">{{ $product->description }}</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-2xl font-bold text-[#007D7D]">Rs {{ number_format($product->price, 2) }}</span>
                                        @if($product->stock > 0)
                                            <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form">
                                                @csrf
                                                <div class="flex items-center">
                                                    <input type="number" 
                                                        name="quantity" 
                                                        value="1" 
                                                        min="1" 
                                                        max="{{ $product->stock }}" 
                                                        class="w-16 mr-2 border rounded px-2 py-1">
                                                    <button type="submit" class="bg-[#007D7D] text-white px-4 py-2 rounded hover:bg-[#006666] flex items-center gap-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                        </svg>
                                                        Add
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <button class="bg-gray-300 text-gray-600 px-4 py-2 rounded flex items-center gap-1" disabled>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                Out of Stock
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">No products available in this category at the moment.</p>
                    </div>
                @endif
            </div>
        </section>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            // Wishlist functionality
            document.querySelectorAll('.wishlist-btn').forEach(button => {
                button.addEventListener('click', async function() {
                    const productId = this.dataset.id;
                    const inWishlist = this.dataset.inWishlist === 'true';
                    const svg = this.querySelector('svg');
                    
                    try {
                        const response = await fetch('/wishlist', {
                            method: inWishlist ? 'DELETE' : 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ product_id: productId })
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 401) {
                                window.location.href = "{{ route('login') }}";
                                return;
                            }
                            throw new Error(data.message || 'Failed to update wishlist');
                        }

                        // Toggle the heart icon
                        if (inWishlist) {
                            svg.classList.remove('text-red-500', 'fill-current');
                            svg.classList.add('text-gray-400');
                            this.dataset.inWishlist = 'false';
                            showNotification('Removed from wishlist', '#5E3023');
                        } else {
                            svg.classList.add('text-red-500', 'fill-current');
                            svg.classList.remove('text-gray-400');
                            this.dataset.inWishlist = 'true';
                            showNotification('Added to wishlist', '#5E3023');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        if (error.message.includes('401')) {
                            window.location.href = "{{ route('login') }}";
                        } else {
                            alert(error.message || 'An error occurred');
                        }
                    }
                });
            });

            // Cart form submission
            document.querySelectorAll('.add-to-cart-form').forEach(form => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const form = this;
                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalButtonText = submitButton.innerHTML;
                    
                    // Disable button during submission
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Adding...
                    `;

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'Failed to add to cart');
                        }

                        // Show success notification
                        showNotification(data.message || 'Item added to cart', '#007D7D');
                        
                        // Optional: Update cart counter if you have one
                        if (typeof updateCartCounter === 'function') {
                            updateCartCounter();
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert(error.message || 'An error occurred while adding to cart');
                    } finally {
                        // Re-enable button
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalButtonText;
                    }
                });
            });

            function showNotification(message, bgColor) {
                const notification = document.createElement('div');
                notification.className = 'fixed bottom-5 right-5 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transition-opacity duration-300 opacity-0';
                notification.style.backgroundColor = bgColor;
                notification.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>${message}</span>
                `;
                document.body.appendChild(notification);
                
                // Show notification
                setTimeout(() => {
                    notification.classList.add('opacity-100');
                }, 10);
                
                // Hide after 3 seconds
                setTimeout(() => {
                    notification.classList.remove('opacity-100');
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }
        });
    </script>

    @include('partials.footer')
@endsection