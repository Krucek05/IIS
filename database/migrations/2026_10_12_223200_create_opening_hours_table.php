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
        Schema::create('opening_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pool_id')->nullable()
                                        ->constrained('pools')
                                        ->nullOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1 = Monday, ... 7 = Sunday
            $table->time('open_from');
            $table->time('open_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opening_hours');
    }
};
