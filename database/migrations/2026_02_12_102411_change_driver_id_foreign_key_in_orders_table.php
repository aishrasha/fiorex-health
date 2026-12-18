<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // 1️⃣ Drop old foreign key
            $table->dropForeign(['driver_id']);

            // If needed (only if type mismatch)
            // $table->unsignedBigInteger('driver_id')->nullable()->change();

            // 2️⃣ Add new foreign key to drivers table
            $table->foreign('driver_id')
                  ->references('id')
                  ->on('drivers')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // Drop new foreign key
            $table->dropForeign(['driver_id']);

            // Re-add old foreign key (users table)
            $table->foreign('driver_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }
};
