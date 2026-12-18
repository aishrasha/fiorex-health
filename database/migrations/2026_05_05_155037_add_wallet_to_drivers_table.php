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
        Schema::table('drivers', function (Blueprint $table) {
             // 💰 Driver wallet balance
            $table->decimal('wallet', 10, 2)
                  ->default(0)
                  ->comment('Driver wallet balance');

            // 💵 COD collected amount
            $table->decimal('cod_collected', 10, 2)
                  ->default(0)
                  ->comment('Total COD collected by driver');

            // 📊 Monthly salary (if fixed model)
            $table->decimal('monthly_salary', 10, 2)
                  ->nullable()
                  ->comment('Driver monthly salary');

            // 🆔 Driver code
            $table->string('driver_code')
                  ->nullable()
                  ->unique()
                  ->comment('Unique driver code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'wallet',
                'cod_collected',
                'monthly_salary',
                'driver_code'
            ]);
        });
    }
};
