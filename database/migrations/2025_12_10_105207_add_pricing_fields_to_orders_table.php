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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('distance', 8, 2)->nullable()->after('status');
            $table->decimal('base_fare', 10, 2)->nullable()->after('distance');
            $table->decimal('rate_per_km', 10, 2)->nullable()->after('base_fare');
            $table->decimal('fuel_surcharge', 10, 2)->nullable()->after('rate_per_km');
            $table->decimal('total_amount', 10, 2)->nullable()->after('fuel_surcharge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
