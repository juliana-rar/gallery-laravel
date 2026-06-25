<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Port of the old Django `slugs.generate_unique_slug` helper: build a slug from
 * a title and append -2, -3, ... until it no longer collides with an existing row.
 */
trait GeneratesUniqueSlug
{
    protected static function bootGeneratesUniqueSlug(): void
    {
        static::saving(function ($model) {
            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = $model->generateUniqueSlug($model->title);
            }
        });
    }

    public function generateUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $i = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
