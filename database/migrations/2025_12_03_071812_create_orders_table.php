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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->nullable();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('pickup_address')->nullable();
            $table->string('pickup_phone')->nullable();
            $table->string('pickup_contact')->nullable();

            $table->foreignId('industry_id')
                ->nullable()
                ->constrained('order_industries')
                ->cascadeOnDelete();

            $table->foreignId('service_id')
                ->nullable()
                ->constrained('order_services')
                ->cascadeOnDelete();

            $table->boolean('daily_pickup')->default(false);
            $table->boolean('pickup')->default(false);

            // Pickup scheduled datetime
            $table->dateTime('pickup_datetime')->nullable();

            // Pickup steps stored as JSON array
            $table->json('pickup_steps')->nullable();

            $table->foreignId('item_type_id')
                ->nullable()
                ->constrained('order_item_types')
                ->cascadeOnDelete();

            // Temperature options (FK → order_temperatures)
            $table->foreignId('temperature_option_id')
                ->nullable()
                ->constrained('order_temperatures')
                ->cascadeOnDelete();

            $table->integer('package_count')->default(1);
            $table->string('dropoff_address')->nullable();
            $table->string('dropoff_phone')->nullable();
            $table->string('dropoff_contact')->nullable();

            // Delivery type (FK → order_deliveries)
            $table->foreignId('delivery_option_id')
                ->nullable()
                ->constrained('order_deliveries')
                ->cascadeOnDelete();

            // Scheduled delivery
            $table->dateTime('delivery_datetime')->nullable();
            $table->json('dropoff_steps')->nullable();
            $table->text('notes')->nullable();
            $table->text('attachments')->nullable(); // file URLs or JSON

            $table->enum('status', [
                'pending',
                'accepted',
                'picked',
                'in_transit',
                'delivered',
                'cancelled',
            ])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
