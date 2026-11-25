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
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('qris_path')->nullable();
            $table->text('payment_notes')->nullable();
            $table->decimal('entry_fee', 12, 2)->default(0);
            $table->decimal('prize_pool', 12, 2)->default(0);
            $table->unsignedInteger('max_slots');
            $table->unsignedInteger('remaining_slots');
            $table->dateTime('start_date');
            $table->enum('status', ['open', 'closed', 'ongoing', 'finished'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
