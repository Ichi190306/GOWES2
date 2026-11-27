<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_FULFILLED = 'fulfilled';

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'pickup_at' => 'immutable_datetime',
            'due_at' => 'immutable_datetime',
            'payment_expires_at' => 'immutable_datetime',
            'rate_snapshot' => 'array',
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function bikeUnit(): BelongsTo
    {
        return $this->belongsTo(BikeUnit::class, 'bike_unit_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function overlaps(\DateTimeInterface $start, \DateTimeInterface $end): bool
    {
        return $this->pickup_at < $end && $this->due_at > $start;
    }
}
