<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            // Expand enum constraints cleanly on both MySQL and SQLite to support Headshot & Simple BG
            $table->string('style', 32)->default('half_body')->change();
            $table->string('background', 32)->default('plain')->change();
            $table->unsignedTinyInteger('max_revisions')->default(3)->change();

            $table->string('service_type', 50)->default('kpop_fanart')->after('commission_number');
            $table->string('usage_type', 32)->default('personal')->after('service_type');
            $table->boolean('add_accessories')->default(false)->after('background');
            $table->boolean('is_rush')->default(false)->after('add_accessories');
            $table->unsignedBigInteger('background_fee')->default(0)->after('base_price');
            $table->unsignedBigInteger('accessories_fee')->default(0)->after('background_fee');
            $table->unsignedBigInteger('rush_fee')->default(0)->after('accessories_fee');
            $table->string('delivery_contact', 150)->nullable()->after('description');
            $table->date('preferred_deadline')->nullable()->after('delivery_contact');
            $table->boolean('agreed_to_terms')->default(true)->after('preferred_deadline');
            $table->timestamp('agreed_at')->nullable()->after('agreed_to_terms');
            $table->text('revision_notes')->nullable()->after('admin_notes');
        });
    }

    public function down(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->dropColumn([
                'service_type',
                'usage_type',
                'add_accessories',
                'is_rush',
                'background_fee',
                'accessories_fee',
                'rush_fee',
                'delivery_contact',
                'preferred_deadline',
                'agreed_to_terms',
                'agreed_at',
                'revision_notes',
            ]);
        });
    }
};
