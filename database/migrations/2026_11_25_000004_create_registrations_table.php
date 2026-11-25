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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->unique()->constrained('teams')->restrictOnDelete();
            $table->foreignId('tournament_id')->constrained('tournaments')->restrictOnDelete();
            $table->string('invoice_code')->unique();
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->string('proof_path')->nullable();
            $table->enum('status', ['unpaid', 'pending', 'verified', 'rejected'])->default('unpaid');
            $table->text('rejection_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
