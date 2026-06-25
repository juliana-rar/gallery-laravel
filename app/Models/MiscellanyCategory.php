<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MiscellanyCategory extends Model
{
    protected $fillable = ['title', 'title_en', 'slug'];

    public $timestamps = false;

    protected $casts = [
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (MiscellanyCategory $category) {
            $category->slug = Str::slug($category->title);
        });

        static::creating(function (MiscellanyCategory $category) {
            $category->created_date ??= now();
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(Miscellany::class, 'category_id');
    }
}
