<?php

namespace App\Services;

use App\Models\BikeModel;
use App\Models\BikeUnit;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingAvailability
{
    public function countAvailable(BikeModel $bikeModel, CarbonImmutable $start, CarbonImmutable $end): int
    {
        $units = $this->candidateUnits($bikeModel)->get();

        return $units->filter(fn (BikeUnit $unit) => ! $this->hasConflict($unit, $start, $end))->count();
    }

    public function lockAvailableUnit(BikeModel $bikeModel, CarbonImmutable $start, CarbonImmutable $end): BikeUnit
    {
        if (DB::transactionLevel() === 0) {
            throw new \LogicException('A transaction is required to lock an available bike unit.');
        }

        $units = $this->candidateUnits($bikeModel)->lockForUpdate()->get();
        foreach ($units as $unit) {
            if (! $this->hasConflict($unit, $start, $end, lock: true)) {
                return $unit;
            }
        }

        throw ValidationException::withMessages([
            'availability' => 'Sepeda ini tidak lagi tersedia pada waktu yang dipilih. Silakan pilih waktu lain.',
        ])->redirectTo(route('bookings.create', $bikeModel->slug));
    }

    private function candidateUnits(BikeModel $bikeModel): Builder
    {
        return BikeUnit::query()
            ->where('bike_model_id', $bikeModel->id)
            ->where('status', 'available')
            ->whereHas('bikeModel', fn (Builder $model) => $model
                ->where('status', 'active')
                ->whereHas('category', fn (Builder $category) => $category->where('status', 'active')))
            ->orderBy('id');
    }

    private function hasConflict(
        BikeUnit $unit,
        CarbonImmutable $start,
        CarbonImmutable $end,
        bool $lock = false
    ): bool {
        $query = Booking::query()
            ->where('bike_unit_id', $unit->id)
            ->where(function (Builder $active) {
                $active->where('status', Booking::STATUS_CONFIRMED)
                    ->orWhere(function (Builder $pending) {
                        $pending->where('status', Booking::STATUS_PENDING_PAYMENT)
                            ->where(function (Builder $hold) {
                                $hold->where('payment_expires_at', '>', now())
                                    ->orWhereHas('payment', fn (Builder $payment) => $payment
                                        ->where('status', Payment::STATUS_SUBMITTED)
                                        ->whereNotNull('proof_path')
                                        ->whereNotNull('submitted_at')
                                        ->whereColumn('payments.submitted_at', '<=', 'bookings.payment_expires_at'));
                            });
                    });
            })
            ->where('pickup_at', '<', $end)
            ->where('due_at', '>', $start);

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->exists();
    }
}
