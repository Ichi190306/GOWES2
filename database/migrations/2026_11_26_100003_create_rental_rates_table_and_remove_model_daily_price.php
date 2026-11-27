<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_rates', function (Blueprint $table) {
            $table->id();
            $table->string('rate_key', 40)->unique();
            $table->string('label', 100);
            $table->decimal('amount', 10, 2);
            $table->timestamps();
        });

        $now = now();

        DB::table('rental_rates')->insert([
            ['rate_key' => 'four_hours', 'label' => '4 hours', 'amount' => '35000.00', 'created_at' => $now, 'updated_at' => $now],
            ['rate_key' => 'additional_hour', 'label' => 'Additional hour', 'amount' => '10000.00', 'created_at' => $now, 'updated_at' => $now],
            ['rate_key' => 'twenty_four_hours', 'label' => '24 hours', 'amount' => '60000.00', 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::table('bike_models', function (Blueprint $table) {
            $table->dropColumn('rental_price_per_day');
        });
    }

    public function down(): void
    {
        Schema::table('bike_models', function (Blueprint $table) {
            $table->decimal('rental_price_per_day', 10, 2)->default(60000);
        });

        Schema::dropIfExists('rental_rates');
    }
};
