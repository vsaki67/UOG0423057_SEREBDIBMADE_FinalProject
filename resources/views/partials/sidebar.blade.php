<!-- Sidebar -->
<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-[#007D7D] border-r border-[#006666] min-h-screen">
        
        <!-- Logo -->
        <div class="flex items-center justify-center h-20 px-4 border-b border-[#006666] bg-[#006666]">
            <a href="/" class="flex items-center space-x-2">
                <img 
                    src="{{ asset('Images_used/homepage_images/SERENDIB-Made(1).png') }}" 
                    alt="SerendibMade Logo"
                    class="h-12 w-auto"
                >
                <div class="text-2xl font-bold">
                    <span style="font-family: 'Cinzel Decorative', serif; color: white">SERENDIB</span>
                    <span style="font-family: 'Raleway', sans-serif; color: #d1e0e0">MADE</span>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <div class="flex flex-col flex-grow px-4 py-6 overflow-y-auto space-y-2">
            @auth
                {{-- Admin Links --}}
                @if(Auth::user()->role === 'admin')
                    <a href="\dashboard" class="block px-4 py-2 text-white bg-[#005c5c] rounded">Dashboard</a>
                    <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Orders</a>
                    <a href="{{ route('admin.products.pgindex') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Products</a>
                    <a href="{{ route('admin.artisans.index') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Artisans</a>
                    <a href="{{ route('admin.customers.index') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Customers</a>
                    <a href="{{ route('admin.sales_analytics') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Sales & Analytics</a>
                    <a href="/" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Preview Site</a>
                    <!--<a href="#" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Reviews</a>-->

                {{-- Artisan Links --}}
                @elseif(Auth::user()->role === 'artisan')
                    <a href="\dashboard" class="block px-4 py-2 text-white bg-[#005c5c] rounded">Dashboard</a>
                    <a href="{{ route('artisan.products.index') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">My Products</a>
                    <a href="{{ route('artisan.orders.index') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">My Orders</a>
                    <a href="{{ route('artisan.analytics') }}" class="block px-4 py-2 text-white hover:bg-[#006666] rounded">Analytics</a>
                @endif
            @endauth
        </div>

        <!-- User Profile -->
        @auth
        <div class="p-4 border-t border-[#006666] bg-[#006666]">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-[#8bd3d3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs font-medium text-[#8bd3d3] capitalize">{{ Auth::user()->role }}</p>
                </div>
            </div>
        </div>
        @endauth

    </div>
</div>
