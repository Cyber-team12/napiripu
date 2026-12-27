<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('courier_code'); // jne, jnt, sicepat, etc.
            $table->string('courier_service')->nullable();
            $table->string('tracking_number')->nullable();
            $table->enum('status', [
                'pending', 'picked_up', 'in_transit', 'delivered', 'returned',
            ])->default('pending');
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedInteger('estimated_days')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->json('tracking_history')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('tracking_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
