<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Property::create([
            'name' => 'Sunny Apartment',
            'description' => 'A bright apartment in the city center.',
            'price_per_night' => 100.00,
        ]);

        Property::create([
            'name' => 'Cozy Cottage',
            'description' => 'A small cozy cottage in the countryside.',
            'price_per_night' => 80.00,
        ]);

        Property::create([
            'name' => 'Luxury Villa',
            'description' => 'Spacious villa with swimming pool and garden.',
            'price_per_night' => 250.00,
        ]);

    }
}
