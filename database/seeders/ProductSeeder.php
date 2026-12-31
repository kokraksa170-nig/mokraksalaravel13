<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Create the category first and get its id
        $catid = DB::table('categories')->insertGetId([
            'categoryname' => 'Drinks',
            'description'  => 'Beverages',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        DB::table('products')->insert([
            ['ProductName' => 'Coca Cola', 'description' => 'Soft drink',   'price' => 1.5,  'qty' => 100, 'catid' => $catid, 'created_at' => now(), 'updated_at' => now()],
            ['ProductName' => 'Pepsi',     'description' => 'Soft drink',   'price' => 1.25, 'qty' => 80,  'catid' => $catid, 'created_at' => now(), 'updated_at' => now()],
            ['ProductName' => 'Water',     'description' => 'Natural water', 'price' => 0.75, 'qty' => 200, 'catid' => $catid, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}