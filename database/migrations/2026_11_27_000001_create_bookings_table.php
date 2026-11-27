<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->char('public_reference', 26)->unique();
            $table->uuid('submission_token')->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('bike_unit_id')->constrained('bike_units')->restrictOnDelete();
            $table->string('bike_brand_snapshot', 100);
            $table->string('bike_model_snapshot', 150);
            $table->string('bike_category_snapshot', 100);
            $table->dateTime('pickup_at');
            $table->dateTime('due_at');
            $table->unsignedTinyInteger('duration_hours');
            $table->json('rate_snapshot');
            $table->decimal('total_amount', 10, 2);
            $table->dateTime('payment_expires_at');
            $table->enum('status', ['pending_payment', 'confirmed', 'cancelled', 'expired', 'fulfilled'])
                ->default('pending_payment');
            $table->timestamps();

            $table->index(['bike_unit_id', 'status', 'pickup_at', 'due_at'], 'bookings_unit_status_time_index');
            $table->index(['status', 'payment_expires_at'], 'bookings_status_expiry_index');
            $table->index(['customer_id', 'created_at'], 'bookings_customer_created_index');
            $table->index(['status', 'created_at'], 'bookings_status_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
