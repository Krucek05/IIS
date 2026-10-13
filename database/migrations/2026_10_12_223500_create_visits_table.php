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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                    ->constrained('tickets')
                    ->cascadeOnDelete();
            $table->foreignId('pool_id')
                    ->constrained('pools')
                    ->cascadeOnDelete();
            $table->foreignId('recorded_by_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            $table->time('entered_at');
            $table->time('exited_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
