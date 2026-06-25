<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class GalleryCategory extends Model
{
    protected $fillable = ['title', 'title_en', 'slug'];

    public $timestamps = false;

    protected $casts = [
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Mirrors Django: slug is always re-derived from the title on save.
        static::saving(function (GalleryCategory $category) {
            $category->slug = Str::slug($category->title);
        });

        static::creating(function (GalleryCategory $category) {
            $category->created_date ??= now();
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class, 'category_id');
    }
}
