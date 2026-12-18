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
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            // General
            $table->boolean('email_alerts')->default(0);
            $table->boolean('sms_alerts')->default(0);

            // Operations
            $table->boolean('delivery_complete')->default(0);
            $table->boolean('delay_alert')->default(0);
            $table->boolean('temperature_breach')->default(0);

            // Billing
            $table->boolean('invoice_reminder')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
