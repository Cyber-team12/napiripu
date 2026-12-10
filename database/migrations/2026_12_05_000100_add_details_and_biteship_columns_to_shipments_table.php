<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('courier_name')->nullable()->after('courier_code');
            $table->string('biteship_order_id')->nullable()->after('tracking_number');
            $table->string('biteship_tracking_id')->nullable()->after('biteship_order_id');
            $table->string('tracking_url')->nullable()->after('biteship_tracking_id');
            $table->unsignedInteger('weight')->default(250)->after('shipping_cost');
            $table->string('origin_postal_code', 10)->nullable()->after('weight');
            $table->string('destination_area_id', 100)->nullable()->after('origin_postal_code');
            $table->json('biteship_response')->nullable()->after('tracking_history');

            $table->index('biteship_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropIndex(['biteship_order_id']);
            $table->dropColumn([
                'courier_name',
                'biteship_order_id',
                'biteship_tracking_id',
                'tracking_url',
                'weight',
                'origin_postal_code',
                'destination_area_id',
                'biteship_response',
            ]);
        });
    }
};
