<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Customer One',
                'email' => 'customer1@example.com',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ],
            [
                'name' => 'Customer Two',
                'email' => 'customer2@example.com',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]
        ]);
    }
}