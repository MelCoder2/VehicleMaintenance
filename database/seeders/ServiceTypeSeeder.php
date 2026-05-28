<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Oil Change',            'interval_miles' => 5000,  'interval_days' => 180],
            ['name' => 'Tire Rotation',         'interval_miles' => 7500,  'interval_days' => 180],
            ['name' => 'Brake Inspection',      'interval_miles' => 15000, 'interval_days' => 365],
            ['name' => 'Air Filter Replacement','interval_miles' => 15000, 'interval_days' => 365],
            ['name' => 'Transmission Service',  'interval_miles' => 30000, 'interval_days' => 730],
            ['name' => 'Coolant Flush',         'interval_miles' => 30000, 'interval_days' => 730],
            ['name' => 'Spark Plug Replacement','interval_miles' => 30000, 'interval_days' => 730],
            ['name' => 'Battery Check',         'interval_miles' => null,  'interval_days' => 365],
            ['name' => 'Wheel Alignment',       'interval_miles' => 12000, 'interval_days' => 365],
            ['name' => 'Wiper Blade Replacement','interval_miles' => null, 'interval_days' => 365],
        ];

        foreach ($types as $type) {
            ServiceType::firstOrCreate(['name' => $type['name']], $type);
        }
    }
}