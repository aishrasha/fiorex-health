<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['name' => 'Blood Sample', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tissue Sample', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Medical Equipment', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Other', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('order_item_types')->insertOrIgnore($rows);
    }
}
