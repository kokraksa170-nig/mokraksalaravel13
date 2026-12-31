<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Category')->insert([
            [
                'categoryname'=>'Food',
                'description'=>'Add Food'
            ],

            [
                'categoryname'=>'Soft Drink',
                'description'=>'Add Soft Drink',
            ],

            [
                'categoryname'=>'Beer',
                'description'=>'Add Beer',
            ]
        ]);
    }
}
