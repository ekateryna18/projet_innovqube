<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first(); // assumes you have at least 1 user
        $property = Property::first();

        Booking::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(3),
            'total_price' => $property->price_per_night * 2,
        ]);
    }
}
