<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bike_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bike_model_id')->constrained('bike_models')->restrictOnDelete();
            $table->string('inventory_code', 50)->unique();
            $table->enum('physical_condition', ['good', 'fair', 'poor'])->default('good');
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['bike_model_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bike_units');
    }
};
