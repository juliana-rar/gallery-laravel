<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HeroPhoto extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'title', 'title_en', 'subtitle', 'subtitle_en',
        'image', 'order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (HeroPhoto $p) => $p->created_date ??= now());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : '';
    }
}
