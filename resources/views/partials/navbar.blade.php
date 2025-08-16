@if(!request()->is('dashboard*'))  
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <!-- Discount Notification Bar -->
    <div class="bg-gray-700 text-white py-2 px-4 text-sm font-medium flex flex-wrap items-center justify-center relative text-center">
        <span class="block w-full sm:w-auto">🎉 Get 10% off your first order! Use code: <strong>WELCOME10</strong></span>
        <button 
            class="absolute right-4 text-white hover:text-gray-200 text-lg leading-none focus:outline-none"
            onclick="this.parentElement.style.display='none'"
            aria-label="Dismiss"
        >
            &times;
        </button>
    </div>

    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <a href="/" class="flex items-center">
                    <img 
                        src="{{ asset('Images_used/homepage_images/SERENDIB-Made(1).png') }}" 
                        alt="SerendibMade Logo"
                        class="h-10 w-auto mr-2"
                    >
                    <div class="text-2xl font-bold">
                        <span style="font-family: 'Cinzel Decorative', serif; color: #007D7D">SERENDIB</span>
                        <span style="font-family: 'Raleway', sans-serif; color: #7b8b8e">MADE</span>
                    </div>
                </a>
            </div>

            <!-- Hamburger Button for Mobile -->
            <button id="mobileMenuBtn" class="lg:hidden text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" 
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="/" class="text-gray-700 hover:text-[#007D7D] transition">Home</a>
                <a href="{{ Auth::check() ? '/productpg' : '#' }}" 
                   @if(!Auth::check()) onclick="showLoginModal()" @endif
                   class="text-gray-700 hover:text-[#007D7D] transition">Products</a>
                <a href="{{ Auth::check() ? '/aboutus' : '#' }}" 
                   @if(!Auth::check()) onclick="showLoginModal()" @endif
                   class="text-gray-700 hover:text-[#007D7D] transition">About Us</a>
                <a href="{{ Auth::check() ? '/artisanpg' : '#' }}" 
                   @if(!Auth::check()) onclick="showLoginModal()" @endif
                   class="text-gray-700 hover:text-[#007D7D] transition">Artisan</a>
                <a href="{{ Auth::check() ? '/contactus' : '#' }}" 
                   @if(!Auth::check()) onclick="showLoginModal()" @endif
                   class="text-gray-700 hover:text-[#007D7D] transition">Contact Us</a>

                @auth
                    @if(Auth::user()->role === 'customer')
                        <a href="/wishlist" class="text-gray-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M4.318 6.318a4.5 4.5 0 000 
                                       6.364L12 20.364l7.682-7.682a4.5 
                                       4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 
                                       4.5 0 00-6.364 0z" />
                            </svg>
                        </a>
                        <a href="/cart" class="text-gray-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 
                                       5M7 13l-2 9h14l-2-9M10 21a2 2 0 
                                       11-4 0 2 2 0 014 0zm10 0a2 2 0 
                                       11-4 0 2 2 0 014 0z" />
                            </svg>
                        </a>
                    @endif
                @endauth

                <!-- Language Dropdown 
                <div class="relative dropdown">
                    <button class="text-gray-700 hover:text-[#007D7D] transition flex items-center dropdown-btn">
                        <span id="currentLang">EN</span> 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="dropdown-menu absolute right-0 mt-2 w-24 bg-white rounded-md shadow-lg py-1 hidden">
                        <button onclick="changeLang('EN')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-[#F2E6D8]">English</button>
                        <button onclick="changeLang('JP')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-[#F2E6D8]">日本語</button>
                    </div>
                </div>-->
            </div>

            <!-- Right Side: Auth Info -->
            <div class="hidden lg:flex items-center space-x-4">
                @auth
                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'artisan')
                        <div class="relative">
                            <button class="flex items-center space-x-2 bg-[#E6F7F7] px-3 py-1 rounded-full shadow-sm dropdown-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#007D7D]" fill="none" 
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5.121 17.804A9 9 0 1118.879 6.196 
                                             9 9 0 015.121 17.804zM15 11a3 3 0 
                                             11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-[#007D7D] font-medium">
                                    Hello, {{ Auth::user()->name }}
                                </span>
                            </button>
                            <div class="dropdown-menu absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-1 hidden">
                                <a href="/dashboard" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#F2E6D8]">📈 Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-[#F2E6D8]">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-2 bg-[#E6F7F7] px-3 py-1 rounded-full shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#007D7D]" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5.121 17.804A9 9 0 1118.879 6.196 
                                         9 9 0 015.121 17.804zM15 11a3 3 0 
                                         11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-[#007D7D] font-medium">
                                Hello, {{ Auth::user()->name }}
                            </span>
                        </div>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="button" onclick="showLogoutModal()" class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-full transition shadow-sm flex items-center space-x-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" 
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 14a9 9 0 110-18 9 9 0 010 18z"/>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    @endif
                @else
                    <a href="/loginpg" class="text-gray-700 hover:text-[#007D7D] transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" 
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 
                                   018 0zM12 14a7 7 0 00-7 7h14a7 
                                   7 0 00-7-7z"></path>
                        </svg>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobileMenu" class="lg:hidden hidden flex-col space-y-4 py-4 border-t border-gray-200">
            <a href="/" class="block text-gray-700 hover:text-[#007D7D] transition">Home</a>
            <a href="{{ Auth::check() ? '/productpg' : '#' }}" 
               @if(!Auth::check()) onclick="showLoginModal()" @endif
               class="block text-gray-700 hover:text-[#007D7D] transition">Products</a>
            <a href="{{ Auth::check() ? '/aboutus' : '#' }}" 
               @if(!Auth::check()) onclick="showLoginModal()" @endif
               class="block text-gray-700 hover:text-[#007D7D] transition">About Us</a>
            <a href="{{ Auth::check() ? '/artisanpg' : '#' }}" 
               @if(!Auth::check()) onclick="showLoginModal()" @endif
               class="block text-gray-700 hover:text-[#007D7D] transition">Artisan</a>
            <a href="{{ Auth::check() ? '/contactus' : '#' }}" 
               @if(!Auth::check()) onclick="showLoginModal()" @endif
               class="block text-gray-700 hover:text-[#007D7D] transition">Contact Us</a>
        </div>
    </div>

</nav>


<!-- Login Modal -->
<div id="loginModal" class="fixed inset-0 bg-[rgba(0,0,0,0.7)] hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full text-center">
        <h2 class="text-lg font-semibold mb-4">Login Required</h2>
        <p class="mb-4">Please log in to access this page.</p>
        <a href="/loginpg" class="bg-[#007D7D] text-white px-4 py-2 rounded hover:bg-[#005f5f]">Go to Login</a>
        <button onclick="closeLoginModal()" class="ml-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Close</button>
    </div>
</div>
<!-- Custom Logout Modal -->
<div id="logout-modal" class="hidden fixed inset-0 flex items-center justify-center z-50" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm w-full text-center">
        <h2 class="text-lg font-semibold mb-4">Are you sure you want to log out?</h2>
        <div class="flex justify-center space-x-4">
            <button onclick="confirmLogout()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                Yes
            </button>
            <button onclick="hideLogoutModal()" class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
    // Mobile menu toggle
    document.getElementById('mobileMenuBtn').addEventListener('click', function () {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });

    function showLoginModal() {
        document.getElementById('loginModal').classList.remove('hidden');
        document.getElementById('loginModal').classList.add('flex');
    }
    function closeLoginModal() {
        document.getElementById('loginModal').classList.add('hidden');
        document.getElementById('loginModal').classList.remove('flex');
    }

    // Dropdown toggle
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');
    dropdownBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.nextElementSibling;
            dropdown.classList.toggle('hidden');
        });
    });
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu').forEach(dropdown => dropdown.classList.add('hidden'));
    });
    function changeLang(lang) {
        document.getElementById('currentLang').textContent = lang;
    }
    function showLogoutModal() {
        document.getElementById('logout-modal').classList.remove('hidden');
    }

    function hideLogoutModal() {
        document.getElementById('logout-modal').classList.add('hidden');
    }

    function confirmLogout() {
        // Submit the logout form
        document.getElementById('logout-form').submit();
    }
</script>
@endif
