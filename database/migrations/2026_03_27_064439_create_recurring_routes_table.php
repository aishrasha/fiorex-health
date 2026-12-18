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
        Schema::create('recurring_routes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->time('pickup_time');
            $table->string('days');
            $table->string('drop_location');
            $table->string('temperature_type');
            $table->integer('sla');
            $table->string('status')->default('active');
            $table->foreign('facility_id')
                ->references('id')->on('facilities')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_routes');
    }
};
