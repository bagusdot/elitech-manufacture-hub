<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductionOrder;

class ProductionOrderSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan data dummy untuk order produksi
        ProductionOrder::create([
            'product' => 'Product 1',
            'quantity' => 100,
            'status' => 'pending',
        ]);

        ProductionOrder::create([
            'product' => 'Product 2',
            'quantity' => 200,
            'status' => 'in_progress',
        ]);
    }
}
