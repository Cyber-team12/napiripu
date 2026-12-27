<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('commission_number')->unique();
            $table->enum('type', ['chibi', 'normal'])->default('chibi');
            $table->enum('style', ['half_body', 'full_body'])->default('half_body');
            $table->unsignedTinyInteger('person_count')->default(1);
            $table->enum('background', ['plain', 'custom'])->default('plain');
            $table->text('description')->nullable();
            $table->json('reference_images')->nullable();
            $table->unsignedBigInteger('base_price');
            $table->unsignedBigInteger('total_price');
            $table->enum('status', [
                'pending', 'accepted', 'in_progress', 'revision', 'completed', 'cancelled',
            ])->default('pending');
            $table->json('result_images')->nullable();
            $table->unsignedTinyInteger('revision_count')->default(0);
            $table->unsignedTinyInteger('max_revisions')->default(2);
            $table->timestamp('deadline_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
