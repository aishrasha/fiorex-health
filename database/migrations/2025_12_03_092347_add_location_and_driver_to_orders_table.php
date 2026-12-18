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
             $table->decimal('pickup_lat', 10, 6)->nullable()->after('pickup_address');
            $table->decimal('pickup_lng', 10, 6)->nullable()->after('pickup_lat');

            $table->decimal('dropoff_lat', 10, 6)->nullable()->after('dropoff_address');
            $table->decimal('dropoff_lng', 10, 6)->nullable()->after('dropoff_lat');

            // driver id (nullable until assigned)
            $table->foreignId('driver_id')
                ->nullable()
                ->constrained('users')  // or use 'drivers' if you have separate driver table
                ->nullOnDelete()
                ->after('user_id');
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
