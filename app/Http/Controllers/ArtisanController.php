<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArtisanController extends Controller
{
    public function artisans()
    {
        // Get artisans with their products and categories
        $artisansRaw = DB::table('users')
            ->where('role', 'artisan')
            ->leftJoin('products', 'users.id', '=', 'products.artisan_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'users.id as artisan_id',
                'users.name as artisan_name',
                'products.image_path',
                'products.description',
                DB::raw("categories.name as category_name")
            )
            ->get();

        // Example random Sri Lankan artisan locations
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

        // Group products by artisan
        $artisans = [];
        foreach ($artisansRaw as $row) {
            $id = $row->artisan_id;

            if (!isset($artisans[$id])) {
                $artisans[$id] = (object)[
                    'artisan_id' => $id,
                    'artisan_name' => $row->artisan_name,
                    'categories' => [],
                    'images' => [],
                    'description' => $row->description ?? 'This artisan creates unique handcrafted items from Sri Lanka.',
                    'location' => $locations[array_rand($locations)]
                ];
            }

            if ($row->category_name) {
                $artisans[$id]->categories[] = $row->category_name;
            }

            if ($row->image_path) {
                $artisans[$id]->images[] = $row->image_path;
            }
        }

        // Convert associative array to simple array
        $artisans = array_values($artisans);

        return view('artisanpg', compact('artisans'));
    }
}
