<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesTableSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the sales table with dummy data.
     */
    public function run(): void
    {
        $user = User::first();
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Run ProductsTableSeeder first.');
            return;
        }

        $saleData = [
            [
                'total_amount' => 15500,
                'profit' => 3100,
                'items' => [
                    ['product_id' => 1, 'quantity' => 2, 'price' => 5000, 'total' => 10000],
                    ['product_id' => 2, 'quantity' => 1, 'price' => 5500, 'total' => 5500],
                ]
            ],
            [
                'total_amount' => 8900,
                'profit' => 1780,
                'items' => [
                    ['product_id' => 3, 'quantity' => 5, 'price' => 1500, 'total' => 7500],
                    ['product_id' => 1, 'quantity' => 2, 'price' => 700, 'total' => 1400],
                ]
            ],
            [
                'total_amount' => 22300,
                'profit' => 4460,
                'items' => [
                    ['product_id' => 2, 'quantity' => 3, 'price' => 6000, 'total' => 18000],
                    ['product_id' => 1, 'quantity' => 1, 'price' => 4300, 'total' => 4300],
                ]
            ],
            [
                'total_amount' => 12400,
                'profit' => 2480,
                'items' => [
                    ['product_id' => 2, 'quantity' => 4, 'price' => 3000, 'total' => 12000],
                    ['product_id' => 3, 'quantity' => 1, 'price' => 400, 'total' => 400],
                ]
            ],
            [
                'total_amount' => 19800,
                'profit' => 3960,
                'items' => [
                    ['product_id' => 1, 'quantity' => 6, 'price' => 2800, 'total' => 16800],
                    ['product_id' => 3, 'quantity' => 1, 'price' => 3000, 'total' => 3000],
                ]
            ],
            [
                'total_amount' => 7650,
                'profit' => 1530,
                'items' => [
                    ['product_id' => 1, 'quantity' => 1, 'price' => 5000, 'total' => 5000],
                    ['product_id' => 2, 'quantity' => 1, 'price' => 2650, 'total' => 2650],
                ]
            ],
            [
                'total_amount' => 29500,
                'profit' => 5900,
                'items' => [
                    ['product_id' => 2, 'quantity' => 3, 'price' => 8000, 'total' => 24000],
                    ['product_id' => 3, 'quantity' => 2, 'price' => 2750, 'total' => 5500],
                ]
            ],
            [
                'total_amount' => 11200,
                'profit' => 2240,
                'items' => [
                    ['product_id' => 1, 'quantity' => 3, 'price' => 3200, 'total' => 9600],
                    ['product_id' => 3, 'quantity' => 1, 'price' => 1600, 'total' => 1600],
                ]
            ],
        ];

        foreach ($saleData as $data) {
            $items = $data['items'];
            unset($data['items']);

            $sale = Sale::create([
                ...$data,
                'user_id' => $user?->id ?? 1,
            ]);

            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total'],
                ]);
            }
        }

        $this->command->info('8 sales records with items have been seeded.');
    }
}
