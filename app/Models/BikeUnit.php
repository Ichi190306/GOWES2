<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BikeUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'bike_model_id',
        'inventory_code',
        'physical_condition',
        'status',
        'notes',
    ];

    public function bikeModel(): BelongsTo
    {
        return $this->belongsTo(BikeModel::class, 'bike_model_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeOperational($query)
    {
        return $query->where('status', 'available');
    }
}
