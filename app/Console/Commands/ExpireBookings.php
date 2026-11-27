<?php

namespace App\Console\Commands;

use App\Services\BookingWorkflow;
use Illuminate\Console\Command;

class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire';

    protected $description = 'Expire pending GOWES bookings whose payment hold has ended';

    public function handle(BookingWorkflow $workflow): int
    {
        $expired = $workflow->expireOverdue();

        $this->info("Expired {$expired} booking(s).");

        return self::SUCCESS;
    }
}
