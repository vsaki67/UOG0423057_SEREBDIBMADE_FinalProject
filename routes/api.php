<?php

//use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'index']);

/*Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']); // Get all products
    Route::post('/', [ProductController::class, 'store']); // Add new product
    Route::put('/{id}', [ProductController::class, 'update']); // Update product
    Route::delete('/{id}', [ProductController::class, 'destroy']); // Delete product
});*/
// routes/api.php
//Route::get('/products', [ProductController::class, 'index'])->withoutMiddleware('api');

// routes/api.php
/*Route::get('/test', function () {
    return response()->json(['message' => 'API works!']);
})->withoutMiddleware('api');*/