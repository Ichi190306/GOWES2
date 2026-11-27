<?php

namespace App\Services;

use App\Models\RentalRate;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

class BookingPricing
{
    private const APPROVED_RATES = [
        'four_hours' => 35000,
        'additional_hour' => 10000,
        'twenty_four_hours' => 60000,
    ];

    public function quote(int $durationHours, bool $lockRates = false): array
    {
        if ($durationHours < 4 || $durationHours > 24) {
            throw new \InvalidArgumentException('Rental duration must be between 4 and 24 hours.');
        }

        $query = RentalRate::query()->whereIn('rate_key', array_keys(self::APPROVED_RATES))->orderBy('rate_key');
        if ($lockRates && DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }

        $rates = $query->get()->keyBy('rate_key');
        $rateAmounts = [];
        foreach (self::APPROVED_RATES as $key => $expected) {
            $amount = $rates->has($key) ? $this->rupiah($rates->get($key)->amount) : null;
            if ($amount !== $expected) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Booking prices are unavailable because the configured GOWES rates do not match the approved price list.'
                );
            }
            $rateAmounts[$key] = $amount;
        }

        $total = $durationHours >= 7
            ? $rateAmounts['twenty_four_hours']
            : $rateAmounts['four_hours']
                + max(0, $durationHours - 4) * $rateAmounts['additional_hour'];

        $snapshot = [
            'duration_hours' => $durationHours,
            'rates' => [
                'four_hours' => $rateAmounts['four_hours'],
                'additional_hour' => $rateAmounts['additional_hour'],
                'twenty_four_hours' => $rateAmounts['twenty_four_hours'],
            ],
            'applied_rule' => $durationHours >= 7 ? 'twenty_four_hours_cap' : 'four_hours_plus_additional_hours',
            'total_amount_rupiah' => $total,
        ];

        return [
            'duration_hours' => $durationHours,
            'total_amount' => $total,
            'snapshot' => $snapshot,
        ];
    }

    private function rupiah(string|int $amount): int
    {
        $value = (string) $amount;
        if (! preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $value, $matches)) {
            return -1;
        }

        $fraction = str_pad($matches[2] ?? '', 2, '0');
        if ($fraction !== '00') {
            return -1;
        }

        return (int) $matches[1];
    }
}
