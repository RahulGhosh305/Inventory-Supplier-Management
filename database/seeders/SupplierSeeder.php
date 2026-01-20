<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        // Example suppliers
        Supplier::create([
            'name' => 'ABC Supplier',
            'email' => 'abc@supplier.com',
            'phone' => '01711111111',
        ]);

        Supplier::create([
            'name' => 'XYZ Supplier',
            'email' => 'xyz@supplier.com',
            'phone' => '01722222222',
        ]);

        Supplier::create([
            'name' => 'LMN Supplier',
            'email' => 'lmn@supplier.com',
            'phone' => '01733333333',
        ]);
    }
}
