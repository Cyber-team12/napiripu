<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('promotion_slot')->nullable()->after('promotion_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unique(
                ['promotion_id', 'user_id', 'promotion_slot'],
                'orders_promotion_redemption_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('orders_promotion_redemption_unique');
            $table->dropColumn('promotion_slot');
        });
    }
};
