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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pool_id')
                    ->constrained('pools')
                    ->cascadeOnDelete();
            $table->foreignId('lesson_id')
                ->nullable()
                ->constrained('lessons')
                ->nullOnDelete();
            // If a visitor was injured, maybe it is good to have it linked to his visit 
            $table->foreignId('visit_id')
                ->nullable()
                ->constrained('visits')
                ->nullOnDelete();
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
        Schema::dropIfExists('incidents');
    }
};
