<?php
// app/Http/Controllers/ProductPageController.php
namespace App\Http\Controllers;

use App\Models\Category;

class ProductPageController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();
        return view('productpg', compact('categories'));
    }
}
