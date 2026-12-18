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
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Driver or user ID');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('order_id')->nullable()->comment('Related order ID');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null'); 
            $table->unsignedBigInteger('driver_id')->comment('Driver ID');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');     
            $table->decimal('amount', 10, 2)->comment('Transaction amount');
            $table->decimal('earning', 10, 2)->default(0);
            $table->enum('transaction_type', ['credit', 'debit'])->comment('Credit or debit');
            $table->text('description')->nullable();
            $table->string('type')->comment('cod or client cod');
            $table->tinyInteger('status')
                ->default(0)
                ->comment('0 = Initial, 1 = Approved, 2 = Rejected');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactionlogs');
    }
};
