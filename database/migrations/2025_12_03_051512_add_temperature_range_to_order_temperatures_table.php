<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_temperatures', function (Blueprint $table) {
            $table->integer('min_temperature')->nullable()->after('temperature_name');
            $table->integer('max_temperature')->nullable()->after('min_temperature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_temperatures', function (Blueprint $table) {
            //
        });
    }
};
