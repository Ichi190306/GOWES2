<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Payment;
use App\Notifications\PaymentProofSubmitted;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.gowes', function ($view) {
            $view->with([
                'adminPaymentNotifications' => collect(),
                'pendingPaymentVerificationCount' => 0,
            ]);

            $admin = auth()->user();
            if (! $admin || ! $admin->isAdmin()) {
                return;
            }

            $view->with([
                'adminPaymentNotifications' => $admin->notifications()
                    ->where('type', PaymentProofSubmitted::class)
                    ->latest()
                    ->limit(8)
                    ->get(),
                'pendingPaymentVerificationCount' => Payment::query()
                    ->where('status', Payment::STATUS_SUBMITTED)
                    ->whereHas('booking', fn ($query) => $query->where('status', Booking::STATUS_PENDING_PAYMENT))
                    ->count(),
            ]);
        });
    }
}
