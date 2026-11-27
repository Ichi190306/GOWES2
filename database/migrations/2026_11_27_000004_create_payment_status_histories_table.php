<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->enum('from_status', ['unpaid', 'submitted', 'verified', 'rejected', 'expired'])->nullable();
            $table->enum('to_status', ['unpaid', 'submitted', 'verified', 'rejected', 'expired']);
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('proof_path_snapshot')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['payment_id', 'created_at'], 'payment_history_payment_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_status_histories');
    }
};
