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
        Schema::table('order_activities', function (Blueprint $table) {
             DB::statement("
                ALTER TABLE order_activities
                MODIFY status TINYINT NOT NULL DEFAULT 2
                COMMENT '2=Arrived Pickup,3=Picked Up,4=In Transit,5=Arrived Drop,6=Delivered,7=Completed,8=Temperature Log'
            ");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_activities', function (Blueprint $table) {
            //
        });
    }
};
