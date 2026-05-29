<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::insert([
            [
                'name' => 'Amazon',
                'website' => 'https://amazon.com',
                'status' => true,
            ],
            [
                'name' => 'Flipkart',
                'website' => 'https://flipkart.com',
                'status' => true,
            ],
            [
                'name' => 'Paytm',
                'website' => 'https://paytm.com',
                'status' => true,
            ]
        ]);
    }
}