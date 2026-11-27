<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE rental_rates ADD CONSTRAINT rental_rates_amount_positive CHECK (amount > 0)'
        );
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE rental_rates DROP CHECK rental_rates_amount_positive');
    }
};
