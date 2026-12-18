<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
          $this->call([
            AdminSeeder::class,
            OrderItemTypeSeeder::class,
            OrderTemperatureSeeder::class,
            OrderDeliverySeeder::class,
            OrderIndustrySeeder::class,
            OrderServiceSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
