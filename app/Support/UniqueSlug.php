<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug
{
    public static function generate(string $value, Model $model, ?int $ignoreId = null, int $maxLength = 180): string
    {
        $base = substr(Str::slug($value) ?: 'item', 0, $maxLength);
        $slug = $base;
        $suffix = 2;

        while (static::query($model, $slug, $ignoreId)->exists()) {
            $tail = '-'.$suffix++;
            $slug = substr($base, 0, $maxLength - strlen($tail)).$tail;
        }

        return $slug;
    }

    private static function query(Model $model, string $slug, ?int $ignoreId): Builder
    {
        $query = $model->newQuery()->where('slug', $slug);

        if ($ignoreId !== null) {
            $query->where($model->getKeyName(), '!=', $ignoreId);
        }

        return $query;
    }
}
