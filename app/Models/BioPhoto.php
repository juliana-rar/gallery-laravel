<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BioPhoto extends Model
{
    protected $fillable = ['image', 'caption', 'caption_en', 'order', 'is_active'];

    public $timestamps = false;

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (BioPhoto $photo) => $photo->created_date ??= now());
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : '';
    }
}
