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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            $table->foreignId('ticket_type_id')
                    ->constrained('ticket_types');
            $table->decimal('price_paid', 8, 2);
            $table->date('valid_until')->nullable();
            $table->unsignedInteger('remaining_entries')->nullable();
            $table->enum('status', ['valid', 'expired', 'used']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
