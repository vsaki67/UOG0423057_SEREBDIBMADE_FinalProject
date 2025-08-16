<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Traditional Art', 'Batik', 'Masks', 'Ceylon Spices', 'Tea', 'Gems'];
        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
