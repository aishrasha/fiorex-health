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
            $table->date('date_of_birth')->nullable()->after('last_name');
            $table->string('gender')->nullable();
            $table->string('race_ethnicity')->nullable();
            $table->string('primary_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip')->nullable();
            $table->string('valid_license')->nullable();
            $table->string('license_number')->nullable();
            $table->string('license_state')->nullable();
            $table->date('license_expiration')->nullable();
            $table->string('license_image')->nullable();
            $table->string('applying_with')->nullable();
            $table->string('has_auto_insurance')->nullable();
            $table->string('auto_policy_insurer')->nullable();
            $table->date('auto_policy_expiration')->nullable();
            $table->string('has_ez_pass')->nullable();
            $table->string('smartphone_type')->nullable();
            $table->unsignedBigInteger('vehicle_id')->nullable()->after('id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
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
