<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Makanan Utama', 'icon' => '🍽️'],
            ['name' => 'Minuman',       'icon' => '🥤'],
            ['name' => 'Snack',         'icon' => '🍟'],
            ['name' => 'Dessert',       'icon' => '🍰'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'      => $cat['name'],
                'slug'      => Str::slug($cat['name']),
                'icon'      => $cat['icon'],
                'is_active' => true,
            ]);
        }
    }
}