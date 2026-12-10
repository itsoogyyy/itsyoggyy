<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    // Sample stock for the Campus Supply Store
    public function run(): void
    {
        $now = now();

        $products = [
            ['name' => 'A4 Bond Paper (1 ream)',       'sku' => 'PAP-A4-500',  'quantity' => 24, 'price' => 245.00],
            ['name' => 'Black Ballpen (box of 12)',    'sku' => 'PEN-BLK-12',  'quantity' => 3,  'price' => 96.00],
            ['name' => 'Yellow Pad (80 leaves)',       'sku' => 'PAD-YEL-80',  'quantity' => 40, 'price' => 55.00],
            ['name' => 'Whiteboard Marker (blue)',     'sku' => 'MRK-WB-BLU',  'quantity' => 4,  'price' => 38.50],
            ['name' => 'Long Brown Envelope',          'sku' => 'ENV-LNG-BRN', 'quantity' => 150, 'price' => 6.00],
            ['name' => 'Scientific Calculator',        'sku' => 'CAL-SCI-01',  'quantity' => 2,  'price' => 895.00],
            ['name' => 'USB Flash Drive 32GB',         'sku' => 'USB-32GB',    'quantity' => 12, 'price' => 299.00],
            ['name' => 'Index Cards 3x5 (pack of 100)', 'sku' => 'IDX-3X5-100', 'quantity' => 5,  'price' => 45.00],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert($product + ['created_at' => $now, 'updated_at' => $now]);
        }
    }
}
