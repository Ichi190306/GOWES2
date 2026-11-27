<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->restrictOnDelete();
            $table->string('method', 30)->default('bank_transfer');
            $table->enum('status', ['unpaid', 'submitted', 'verified', 'rejected', 'expired'])
                ->default('unpaid');
            $table->string('proof_path')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at'], 'payments_status_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
