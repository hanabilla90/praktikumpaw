<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dataProducts = [
            [
                'name' => 'Product A',
                'price' => 100000,
                'stock' => 50,
                'sku' => 'PROD-A-001',
            ],
            [
                'name' => 'Product B',
                'price' => 110000,
                'stock' => 60,
                'sku' => 'PROD-B-001',
            ],
            [
                'name' => 'Product C',
                'price' => 120000,
                'stock' => 70,
                'sku' => 'PROD-C-001',
            ],
            [
                'name' => 'Product D',
                'price' => 130000,
                'stock' => 80,
                'sku' => 'PROD-D-001',
            ],
            [
                'name' => 'Product E',
                'price' => 140000,
                'stock' => 90,
                'sku' => 'PROD-E-001',
            ],
        ];

        foreach ($dataProducts as $product) {
            Product::create($product);
        }
    }
}
