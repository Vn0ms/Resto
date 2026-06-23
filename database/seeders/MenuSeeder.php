<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'PAKET - PAKET FEST DINE IN'],
            ['name' => 'PAKET - GACOAN COMBAT DINE IN'],
            ['name' => 'HEAD MENU - MIE DINE IN'],
            ['name' => 'DIMSUM - DIMSUM DINE IN'],
            ['name' => 'ES BUAH - ES BUAH DINE IN'],
            ['name' => 'HEAD MENU - BEVERAGES DINE IN'],
        ];

        foreach ($categories as $cat) {
            $category = \App\Models\Category::create($cat);

            if ($cat['name'] === 'PAKET - PAKET FEST DINE IN') {
                \App\Models\Menu::create([
                    'category_id' => $category->id,
                    'name' => 'PAKET FEST A',
                    'description' => 'Mie Gacoan, Lumpia Udang, Orange',
                    'price' => 25455,
                    'image' => 'https://via.placeholder.com/300x300.png?text=Paket+Fest+A'
                ]);
            } else {
                // Add a dummy item for other categories
                \App\Models\Menu::create([
                    'category_id' => $category->id,
                    'name' => 'Sample ' . $cat['name'],
                    'description' => 'Description for ' . $cat['name'],
                    'price' => 15000,
                    'image' => 'https://via.placeholder.com/300x300.png?text=Sample+Item'
                ]);
            }
        }
    }
}
