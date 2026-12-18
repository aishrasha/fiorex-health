<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // If you need multiple rows, convert to array; here we seed a single settings row.
        DB::table('settings')->insertOrIgnore(
            [
                'base_fare'      => 30.00,
                'price_per_km'   => 8.50,
                'minimum_charge' => 50.00,
                'fuel_surcharge' => 5.00,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'base_fare'      => 40.00,
                'price_per_km'   => 10.00,
                'minimum_charge' => 60.00,
                'fuel_surcharge' => 6.00,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'base_fare'      => 25.00,
                'price_per_km'   => 7.00,
                'minimum_charge' => 45.00,
                'fuel_surcharge' => 4.50,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'base_fare'      => 50.00,
                'price_per_km'   => 12.00,
                'minimum_charge' => 70.00,
                'fuel_surcharge' => 7.00,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'base_fare'      => 35.00,
                'price_per_km'   => 9.00,
                'minimum_charge' => 55.00,
                'fuel_surcharge' => 5.50,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        );
    }
}
