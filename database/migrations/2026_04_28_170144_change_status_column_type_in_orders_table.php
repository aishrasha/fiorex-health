<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            DB::statement("
            ALTER TABLE orders
            MODIFY status TINYINT NOT NULL DEFAULT 0
            COMMENT '0=Pending,1=Assigned,2=Arrived Pickup,3=Picked Up,4=In Transit,5=Arrived Drop,6=Delivered,7=Completed,8=Temperature Log,9=Scheduled'
        ");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
             DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'Pending',
                'Driver Assigned',
                'Accepted',
                'Picked',
                'Transit',
                'Delivered',
                'Cancelled'
            ) NOT NULL DEFAULT 'Pending'
        ");
        });
    }
};
