<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class OrderDeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['delivery_name' => 'Contactless Delivery', 'created_at' => now(), 'updated_at' => now()],
            ['delivery_name' => 'No Signature Required', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('order_deliveries')->insertOrIgnore($rows);
    }
}
