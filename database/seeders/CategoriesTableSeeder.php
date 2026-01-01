<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['name' => 'Drinks', 'icon' => 'fa-coffee'],
            ['name' => 'Snacks', 'icon' => 'fa-burger'],
            ['name' => 'Milk', 'icon' => 'fa-cup-straw'],
            ['name' => 'Grocery', 'icon' => 'fa-basket-shopping'],
            ['name' => 'Electronics', 'icon' => 'fa-tv'],
            ['name' => 'Apparel', 'icon' => 'fa-shirt'],
        ];

        foreach ($items as $it) {
            Category::create($it);
        }
    }
}
