<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BikeModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand',
        'name',
        'slug',
        'description',
        'image_path',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BikeCategory::class, 'category_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(BikeUnit::class, 'bike_model_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActiveCatalog($query)
    {
        return $query->where('status', 'active')
            ->whereHas('category', fn ($category) => $category->where('status', 'active'));
    }
}
