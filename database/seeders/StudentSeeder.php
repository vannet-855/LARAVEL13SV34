<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'studentname'=>'Vong Vireak',
                'gender'=>'Male',
                'age'=>23,
                'dob'=>'2005-01-11',
                'subject'=>'Web Project',
                'payment'=>900,
                'phone'=>'078664560'
            ],
            [
                'studentname'=>'Chan Lita',
                'gender'=>'Female',
                'age'=>23,
                'dob'=>'2005-01-19',
                'subject'=>'Python',
                'payment'=>456.89,
                'phone'=>'0686324560'
            ],
            [
                'studentname'=>'Vannet',
                'gender'=>'Male',
                'age'=>23,
                'dob'=>'2005-01-19',
                'subject'=>'Python',
                'payment'=>456.89,
                'phone'=>'0686324561'
            ]
        ]);
    }
}
