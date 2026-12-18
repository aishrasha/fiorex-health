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
            // ✅ FIRST create columns
            $table->unsignedBigInteger('pickup_facility_id')->nullable()->after('id');
            $table->unsignedBigInteger('dropoff_facility_id')->nullable()->after('pickup_facility_id');

            // ✅ THEN add foreign keys
            $table->foreign('pickup_facility_id')
                ->references('id')->on('facilities')
                ->onDelete('cascade');

            $table->foreign('dropoff_facility_id')
                ->references('id')->on('facilities')
                ->onDelete('cascade');

            $table->string('pickup_department')->nullable();
            $table->string('dropoff_department')->nullable();

            $table->string('contact_name')->nullable();
            $table->string('recipient_name')->nullable();

            $table->text('signature_image')->nullable(); // base64 or path
            $table->string('recipient_image')->nullable(); // file upload path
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
