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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
             // Vehicle Details
            $table->string('vehicle_number')->unique(); 
            $table->string('vehicle_company')->nullable(); 
            $table->string('vehicle_model')->nullable();   
            $table->string('vehicle_color', 50)->nullable();
            $table->string('vehicle_picture')->nullable();
            $table->foreignId('assigned_driver_id')
                  ->nullable()
                  ->constrained('drivers')
                  ->nullOnDelete();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
