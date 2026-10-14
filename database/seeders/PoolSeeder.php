<?php

namespace Database\Seeders;

use App\Models\Pool;
use Illuminate\Database\Seeder;

class PoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pool::updateOrCreate(
            ['name' => 'Main pool'],
            [
                'capacity' => 200,
                'water_temperature' => 28.0,
                'type' => 'indoor',
                'is_active' => true,
            ]
        );

        Pool::updateOrCreate(
            ['name' => 'Kids pool'],
            [
                'capacity' => 40,
                'water_temperature' => 30.0,
                'type' => 'outdoor',
                'is_active' => true,
            ]
        );
    }
}
