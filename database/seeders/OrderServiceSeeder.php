<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class OrderServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $rows = [
            ['name' => 'On Demand', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Routed', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Both', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('order_services')->insertOrIgnore($rows);
    }
}
