<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'ProductName' => 'Coca Cola',
                'qty' => 100,
                'price' => 1.50,
                'description' => null,
            ],
            [
                'ProductName' => 'Pepsi',
                'qty' => 80,
                'price' => 1.25,
                'description' => null,
            ],
            [
                'ProductName' => 'Water',
                'qty' => 200,
                'price' => 0.75,
                'description' => null,
            ]
        ]);
    }
}
