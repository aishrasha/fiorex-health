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
             $table->json('order_type')->nullable();      // store cod, prepaid
            $table->string('salary_type')->nullable();   // monthly / per_order
            $table->decimal('cod_limit', 10, 2)->nullable(); // cod limit amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
             $table->dropColumn(['order_type','salary_type','cod_limit']);
        });
    }
};
