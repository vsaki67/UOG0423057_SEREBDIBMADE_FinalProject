<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Get artisans with their categories
        $artisans = DB::table('users')
            ->where('role', 'artisan')
            ->leftJoin('products', 'users.id', '=', 'products.artisan_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'users.id as artisan_id',
                'users.name as artisan_name',
                'products.name as product_name',
                'categories.name as category_name'
            )
            ->get()
            ->groupBy('artisan_id')
            ->map(function ($items) {
                $artisan = $items->first();
                return (object)[
                    'artisan_id' => $artisan->artisan_id,
                    'artisan_name' => $artisan->artisan_name,
                    'categories' => $items->pluck('category_name')->unique()->filter()->all(),
                    'location' => $this->randomLocation(),
                ];
            });

        return view('home', compact('artisans'));
    }

    private function randomLocation()
    {
        $locations = [
            "Kandy, Central Province",
            "Galle, Southern Province",
            "Colombo, Western Province",
            "Jaffna, Northern Province",
            "Matale, Central Province",
            "Kurunegala, North Western Province",
            "Anuradhapura, North Central Province",
            "Batticaloa, Eastern Province"
        ];
        return $locations[array_rand($locations)];
    }
}
