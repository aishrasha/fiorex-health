<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderTemperatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            [
                'temperature_name' => 'Ambient (15–25°C)',
                'min_temperature'  => 15,
                'max_temperature'  => 25,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'temperature_name' => 'Refrigerated (2–8°C)',
                'min_temperature'  => 2,
                'max_temperature'  => 8,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'temperature_name' => 'Frozen (-15 to -25°C)',
                'min_temperature'  => -20,
                'max_temperature'  => -10,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ];

        DB::table('order_temperatures')->insertOrIgnore($rows);
    }
}
