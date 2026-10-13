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
        Schema::create('incident', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pool_id')
                    ->constrained('pools')
                    ->cascadeOnDelete();
            $table->foreignId('lesson_id')
                    ->constrained('lessons')
                    ->nullable()
                    ->cascadeOnDelete();
            $table->foreignId('recorded_by_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            $table->enum('type', ['overcapacity', 'injury', 'technical', 'other']);
            $table->string('happened_at', 32);
            $table->string('description', 512);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident');
    }
};
