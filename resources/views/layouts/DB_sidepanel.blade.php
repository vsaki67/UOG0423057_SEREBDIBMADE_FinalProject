<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SERENDIBMADE')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative&family=Raleway&display=swap" rel="stylesheet" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" />

    <!-- jQuery and DataTables scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Your app CSS and JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/shared.js'])

</head>
<body class="min-h-screen bg-gray-100">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Right Content Area -->
        <div class="flex flex-col flex-1">
            <!-- Top Navigation (always visible) -->
            <header class="bg-white border-b border-gray-200 shadow px-6 py-4">
                <div class="flex items-center justify-between">
                    <!-- Page Title -->
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h1>

                    <!-- User Greeting & Logout -->
                    <div class="flex items-center space-x-4">
                        @auth
                        <!-- Greeting -->
                        <div class="flex items-center space-x-2 bg-[#E6F7F7] px-3 py-1 rounded-full shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#007D7D]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A9 9 0 1118.879 6.196 9 9 0 
                                        015.121 17.804zM15 11a3 3 0 11-6 0 
                                        3 3 0 016 0z" />
                            </svg>
                            <span class="text-[#007D7D] font-medium">
                                Hello, {{ Auth::user()->name }}
                            </span>
                        </div>

                        <form id="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="button" 
                                class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-full transition shadow-sm flex items-center space-x-1"
                                onclick="showLogoutModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 14a9 9 0 110-18 9 9 0 010 18z"/>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                        @endauth
                    </div>
                </div>
                <!-- Custom Modal -->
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
            </header>


            <!-- Page Content -->
            <main class="flex-grow overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
    <script>
        function showLogoutModal() {
            document.getElementById('logout-modal').classList.remove('hidden');
        }

        function hideLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
        }

        function confirmLogout() {
            document.getElementById('logout-form').submit();
        }
    </script>

</body>
</html>
