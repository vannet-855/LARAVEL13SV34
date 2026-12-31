<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'productname' => 'Coca',
                'price' => 4.50,
                'quantity' => 1200,
                'catid' => 2,
            ],
            [
                'productname' => 'Tiger',
                'price' => 6.77,
                'quantity' => 900,
                'catid' => 3,
            ],
        ]);
    }
}
