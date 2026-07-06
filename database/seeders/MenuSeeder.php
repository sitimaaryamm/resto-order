<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            // Makanan Utama (category_id: 1)
            ['category_id' => 1, 'name' => 'Nasi Goreng Spesial',  'price' => 25000, 'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar'],
            ['category_id' => 1, 'name' => 'Mie Ayam Bakso',       'price' => 20000, 'description' => 'Mie ayam dengan bakso sapi pilihan'],
            ['category_id' => 1, 'name' => 'Ayam Bakar Madu',      'price' => 30000, 'description' => 'Ayam bakar dengan bumbu madu spesial'],
            ['category_id' => 1, 'name' => 'Soto Ayam',            'price' => 18000, 'description' => 'Soto ayam kuah bening dengan pelengkap'],

            // Minuman (category_id: 2)
            ['category_id' => 2, 'name' => 'Es Teh Manis',         'price' => 5000,  'description' => 'Teh manis segar dengan es batu'],
            ['category_id' => 2, 'name' => 'Jus Alpukat',          'price' => 12000, 'description' => 'Jus alpukat segar dengan susu'],
            ['category_id' => 2, 'name' => 'Es Jeruk',             'price' => 7000,  'description' => 'Jeruk peras segar dengan es'],
            ['category_id' => 2, 'name' => 'Kopi Susu',            'price' => 10000, 'description' => 'Kopi susu dengan gula aren'],

            // Snack (category_id: 3)
            ['category_id' => 3, 'name' => 'Kentang Goreng',       'price' => 12000, 'description' => 'Kentang goreng crispy dengan saus tomat'],
            ['category_id' => 3, 'name' => 'Pisang Goreng',        'price' => 8000,  'description' => 'Pisang goreng dengan taburan keju'],

            // Dessert (category_id: 4)
            ['category_id' => 4, 'name' => 'Es Krim Coklat',       'price' => 15000, 'description' => 'Es krim coklat premium dengan topping'],
            ['category_id' => 4, 'name' => 'Puding Mangga',        'price' => 10000, 'description' => 'Puding mangga lembut dengan saus'],
        ];

        foreach ($menus as $menu) {
            Menu::create([
                'category_id'  => $menu['category_id'],
                'name'         => $menu['name'],
                'slug'         => Str::slug($menu['name']),
                'description'  => $menu['description'],
                'price'        => $menu['price'],
                'is_available' => true,
            ]);
        }
    }
}