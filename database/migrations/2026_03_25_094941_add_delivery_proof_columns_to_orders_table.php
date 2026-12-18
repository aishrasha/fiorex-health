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
            $table->boolean('signature_required')
                ->default(0)
                ->after('status')
                ->comment('0 = Not required, 1 = Signature required at delivery');
            $table->boolean('photo_required')
                ->default(0)
                ->after('signature_required')
                ->comment('0 = Not required, 1 = Photo required at delivery');
            $table->boolean('temperature_required')
                ->default(0)
                ->after('photo_required')
                ->comment('0 = Not required, 1 = Temperature capture required');
            $table->float('delivery_temperature')->nullable()->after('recipient_image');
            $table->decimal('gps_lat', 10, 7)->nullable()->after('delivery_temperature');
            $table->decimal('gps_lng', 10, 7)->nullable()->after('gps_lat');
            $table->timestamp('delivered_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'signature_required',
                'photo_required',
                'temperature_required'
            ]);
        });
    }
};
