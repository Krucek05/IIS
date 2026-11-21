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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('description', 512); // Hopefully this is enought for description
            $table->unsignedInteger('capacity');
            $table->decimal('price', 8, 2);
            $table->enum('status', ['in_progress', 'completed', 'cancelled']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
