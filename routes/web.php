<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductPageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ArtisanController as FrontArtisanController;

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ArtisanController as AdminArtisanController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SalesAnalyticsController;

use App\Http\Controllers\Artisan\ArtisanProductController;
use App\Http\Controllers\Artisan\ArtisanOrderController;
use App\Http\Controllers\Artisan\ArtisanAnalyticsController;


// ----------------------
// Public Pages
// ----------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productpg', [ProductPageController::class, 'index'])->name('home.product.page');
Route::view('/aboutus', 'aboutus');
Route::get('/artisanpg', [FrontArtisanController::class, 'artisans']);
Route::view('/contactus', 'contactus');
Route::view('/loginpg', 'loginpg');

// Public placeholders for unauthenticated users (cart/wishlist)
Route::view('/cart', 'cart')->name('cart.guest');
Route::view('/wishlist', 'wishlist')->name('wishlist.guest');

// Artisan Registration Page with Default Role
Route::view('/register-artisan', 'registerpg', ['default_role' => 'artisan']);

// ----------------------
// Authentication Routes
// ----------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/registerpg', [AuthController::class, 'showRegisterPage']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ----------------------
// Authenticated Routes
// ----------------------
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::put('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');

    // Orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// ----------------------
// Admin Routes
// ----------------------
Route::middleware(['auth', 'verified', 'can:admin']) ->prefix('admin')->name('admin.')->group(function () {

        // Products
        Route::get('products', [AdminProductController::class, 'index'])->name('products.pgindex');
        Route::post('products', [AdminProductController::class, 'store'])->name('products.pgstore');
        Route::put('products/{product}', [AdminProductController::class, 'update'])->name('products.pgupdate');
        Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.pgdestroy');

        // Artisans
        Route::resource('artisans', AdminArtisanController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('artisans/{id}/edit', [AdminArtisanController::class, 'edit'])->name('artisans.edit');

        // Orders
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}/details', [AdminOrderController::class, 'orderDetails'])->name('orders.details');
        Route::patch('orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::get('orders/export', [AdminOrderController::class, 'exportPDF'])->name('orders.export');
        Route::post('orders/{order}/refund', [AdminOrderController::class, 'refund'])->name('orders.refund');
        Route::post('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

        // Customers
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');

        // Sales Analytics
        Route::get('/sales-analytics', [SalesAnalyticsController::class, 'index'])->name('sales_analytics');
        Route::get('/sales-analytics/export', [SalesAnalyticsController::class, 'export'])->name('sales_export');
        Route::get('/sales-analytics/chart-data', [SalesAnalyticsController::class, 'getFilteredChartData'])->name('sales-analytics.data');

        // Unauthorized access page
        Route::view('/unauthorized', 'errors.403')->name('unauthorized');
    });


// ----------------------
// Artisan Routes
// ----------------------
Route::middleware(['auth', 'verified', 'can:artisan'])->prefix('artisan')->name('artisan.')->group(function () {

    // Products
    Route::get('products', [ArtisanProductController::class, 'index'])->name('products.index');
    Route::get('products/create', [ArtisanProductController::class, 'create'])->name('products.create');
    Route::post('products', [ArtisanProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [ArtisanProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [ArtisanProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [ArtisanProductController::class, 'destroy'])->name('products.destroy');

    // Orders
    Route::get('orders', [ArtisanOrderController::class, 'index'])->name('orders.index');
    Route::put('orders/{order}', [ArtisanOrderController::class, 'update'])->name('orders.update');
    Route::get('orders/{order}', [ArtisanOrderController::class, 'show'])->name('orders.show');

Route::get('analytics', [ArtisanAnalyticsController::class, 'index'])->name('analytics');
    Route::get('analytics/export', [ArtisanAnalyticsController::class, 'export'])->name('export');

});

// ----------------------
// Debug Route
// ----------------------
Route::get('/debug/chart', function () {
    return response()->json([
        'labels' => ['Debug 1', 'Debug 2'],
        'data'   => [100, 200],
        'status' => 'debug_data'
    ]);
});
