<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Samsung S25',
            'description' => 'Latest smartphone',
            'price' => 120000,
            'quantity' => 15,
            'supplier_id' => 1, // ABC Supplier
        ]);

        Product::create([
            'name' => 'iPhone 14',
            'description' => 'Apple flagship',
            'price' => 150000,
            'quantity' => 10,
            'supplier_id' => 2, // XYZ Supplier
        ]);

        Product::create([
            'name' => 'Xiaomi Note 12',
            'description' => 'Budget phone',
            'price' => 40000,
            'quantity' => 25,
            'supplier_id' => 3, // LMN Supplier
        ]);
    }
}
