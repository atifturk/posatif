<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuppliersTableSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the suppliers table with dummy data.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PAK CHANA AUTO',
                'contact_person' => 'Muhammad Ali',
                'email' => 'info@pakchanauto.com',
                'phone' => '0300-1234567',
                'address' => '123 Industrial Area, Karachi',
            ],
            [
                'name' => 'TALHA STICKERS',
                'contact_person' => 'Ahmed Hassan',
                'email' => 'contact@talhastickers.pk',
                'phone' => '0321-9876543',
                'address' => '456 Business Zone, Lahore',
            ],
            [
                'name' => 'UNIVERSAL TRADERS',
                'contact_person' => 'Fatima Khan',
                'email' => 'sales@universaltraders.pk',
                'phone' => '0333-5555555',
                'address' => '789 Commerce Street, Islamabad',
            ],
            [
                'name' => 'PREMIER SUPPLIES',
                'contact_person' => 'Hassan Raza',
                'email' => 'hello@premiersupplies.pk',
                'phone' => '0345-1111111',
                'address' => '321 Trade Center, Faisalabad',
            ],
            [
                'name' => 'GLOBAL DISTRIBUTORS',
                'contact_person' => 'Ayesha Ahmed',
                'email' => 'support@globaldist.pk',
                'phone' => '0312-2222222',
                'address' => '654 Market Plaza, Multan',
            ],
            [
                'name' => 'QUALITY IMPORTS',
                'contact_person' => 'Usman Khan',
                'email' => 'info@qualityimports.pk',
                'phone' => '0300-3333333',
                'address' => '987 Commercial Hub, Peshawar',
            ],
            [
                'name' => 'DIRECT WHOLESALE',
                'contact_person' => 'Sara Ali',
                'email' => 'orders@directwholesale.pk',
                'phone' => '0322-4444444',
                'address' => '159 Warehouse District, Hyderabad',
            ],
            [
                'name' => 'RELIABLE MERCHANTS',
                'contact_person' => 'Muhammad Ansar',
                'email' => 'business@reliablemt.pk',
                'phone' => '0335-5555555',
                'address' => '753 Trade Street, Rawalpindi',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info(count($suppliers) . ' suppliers have been seeded.');
    }
}
