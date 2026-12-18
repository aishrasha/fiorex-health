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
        Schema::table('settings', function (Blueprint $table) {
             $table->dropColumn([
                'base_fare',
                'price_per_km',
                'minimum_charge',
                'fuel_surcharge'
            ]);

             $table->string('pricing_type')->nullable()->after('id');

            $table->json('pricing_config')
                ->nullable()
                ->after('pricing_type');

            $table->json('price')
                ->nullable()
                ->after('pricing_config');

            // Update percentage fields
            $table->decimal(
                'commission_percent',
                10,
                2
            )->nullable()->change();

            $table->decimal(
                'driver_percent',
                10,
                2
            )->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
             $table->dropColumn([
                'pricing_type',
                'pricing_config',
                'price'
            ]);

            $table->decimal(
                'base_fare',
                10,
                2
            )->nullable();

            $table->decimal(
                'price_per_km',
                10,
                2
            )->nullable();

            $table->decimal(
                'minimum_charge',
                10,
                2
            )->nullable();

            $table->decimal(
                'fuel_surcharge',
                10,
                2
            )->nullable();
        });
    }
};
