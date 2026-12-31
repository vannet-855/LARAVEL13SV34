<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'categoryname' => 'Food',
                'description' => 'Add food',
            ],
            [
                'categoryname' => 'Soft Drink',
                'description' => 'Add soft Drink',
            ],
            [
                'categoryname' => 'Beer',
                'description' => 'Add Beer',
            ],
        ]);
    }
}
