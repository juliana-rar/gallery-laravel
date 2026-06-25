<?php

namespace App\Models;

use App\Support\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use GeneratesUniqueSlug;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'title', 'title_en', 'slug', 'image',
        'size', 'technique', 'description', 'description_en', 'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : '';
    }
}
