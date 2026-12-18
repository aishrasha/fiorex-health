<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class OrderIndustrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['name' => 'Hospital System', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pharmacy', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Diagnostic Lab', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cell / Gene Therapy', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Other', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('order_industries')->insertOrIgnore($rows);
    }
}
