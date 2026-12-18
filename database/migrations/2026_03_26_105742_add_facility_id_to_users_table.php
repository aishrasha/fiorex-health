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
        Schema::table('users', function (Blueprint $table) {
            // Existing
            $table->foreignId('facility_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // ✅ NEW: STATUS FIELD
            $table->enum('status', ['Active', 'Disabled'])
                ->default('Active')
                ->after('facility_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
