<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $cat = Category::first();

        $products = [
            ['name' => 'Cola (500ml)', 'description' => 'Soft drink', 'price' => 50, 'selling_price' => 50, 'barcode' => '1111111111', 'stock' => 100, 'category_id' => $cat->id ?? null],
            ['name' => 'Potato Chips', 'description' => 'Crispy chips', 'price' => 120, 'selling_price' => 120, 'barcode' => '2222222222', 'stock' => 50, 'category_id' => $cat->id ?? null],
            ['name' => 'Milk (1L)', 'description' => 'Fresh milk', 'price' => 90, 'selling_price' => 90, 'barcode' => '3333333333', 'stock' => 30, 'category_id' => $cat->id ?? null],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
