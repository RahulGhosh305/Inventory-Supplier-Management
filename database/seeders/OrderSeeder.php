<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Example orders
        Order::create([
            'product_id' => 1,
            'quantity' => 2,
            'total_price' => 240000,
            'status' => 'pending',
        ]);

        Order::create([
            'product_id' => 2,
            'quantity' => 1,
            'total_price' => 150000,
            'status' => 'completed',
        ]);

        Order::create([
            'product_id' => 3,
            'quantity' => 5,
            'total_price' => 200000,
            'status' => 'pending',
        ]);
    }
}
