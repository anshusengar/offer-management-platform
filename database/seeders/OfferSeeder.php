<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        Offer::insert([
            [
                'vendor_id' => 1,
                'title' => 'Amazon Credit Card Offer',
                'description' => 'Get cashback on signup',
                'reward_amount' => 500,
                'start_date' => now(),
                'end_date' => now()->addDays(30),
                'application_limit' => 100,
                'status' => 'live',
                'created_by' => 1,
            ],
            [
                'vendor_id' => 2,
                'title' => 'Flipkart Pay Later',
                'description' => 'Earn reward points',
                'reward_amount' => 300,
                'start_date' => now(),
                'end_date' => now()->addDays(20),
                'application_limit' => 50,
                'status' => 'live',
                'created_by' => 1,
            ]
        ]);
    }
}