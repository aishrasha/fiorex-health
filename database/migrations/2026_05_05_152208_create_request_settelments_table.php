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
        Schema::create('request', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->comment('transaction ID');
            $table->foreign('transaction_id')->references('id')->on('transaction_logs')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('type')->comment('driver or client');
            $table->tinyInteger('status')
                ->default(0)
                ->comment('0 = initial, 1 = Approved, 2 = Rejected');
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_settelments');
    }
};
