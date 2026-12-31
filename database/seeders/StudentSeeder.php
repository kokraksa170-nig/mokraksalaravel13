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
                'studentname' => 'Mok Raksa',
                'gender' => 'Male',
                'age' => 22,
                'dob' => '2004-06-20',
                'subject' => 'Web Development',
                'payment' => 450.00,
                'phone' => '081726726',
                'email' => 'mokraksa@gmail.com'
            ],
            [
                'studentname' => 'Hong Kimheang',
                'gender' => 'Male',
                'age' => 22,
                'dob' => '2004-09-10',
                'subject' => 'Database Management',
                'payment' => 650.00,
                'phone' => '095718827',
                'email' => 'hongkimheang@gmail.com'
            ],
                        [
                'studentname' => 'Nhor Phannak',
                'gender' => 'Male',
                'age' => 22,
                'dob' => '2005-06-23',
                'subject' => 'Teacher',
                'payment' => 350.00,
                'phone' => '010281289',
                'email' => 'nhorphannak@gmail.com'
            ]
        ]);
    }
}
