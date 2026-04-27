<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('subject'); // subject_type, subject_id
            $table->enum('action', ['view', 'like', 'share', 'cart', 'purchase']);
            $table->float('weight')->default(1.0);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Composite covering indexes for AI queries
            $table->index(['user_id', 'created_at']);
            $table->index(['subject_type', 'subject_id', 'created_at']);
            $table->index(['user_id', 'subject_type', 'action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
