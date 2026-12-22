<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 40],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 120],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 80],
            ['name' => 'Ruler', 'price' => 1.50, 'stock' => 35],
            ['name' => 'Backpack', 'price' => 24.99, 'stock' => 10],
            ['name' => 'Calculator', 'price' => 15.00, 'stock' => 0],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
