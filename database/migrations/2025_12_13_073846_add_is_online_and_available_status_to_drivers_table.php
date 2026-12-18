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
            $table->tinyInteger('is_online')
                ->default(0)
                ->comment('1 = Driver online in app, 0 = Driver offline')
                ->after('fcm_token');

            $table->tinyInteger('available_status')
                ->default(1)
                ->comment('1 = Driver available/free, 0 = Driver busy/on ride')
                ->after('is_online');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            //
        });
    }
};
