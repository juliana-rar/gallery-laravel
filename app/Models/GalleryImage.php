<?php

namespace App\Models;

use App\Support\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    use GeneratesUniqueSlug;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'title_en', 'slug', 'image',
        'description', 'description_en', 'technique', 'technique_en',
        'paper_size', 'paper_size_en', 'dimensions', 'dimensions_en',
        'year', 'available', 'is_premium', 'is_public', 'is_featured',
        'price', 'order',
    ];

    protected $casts = [
        'available' => 'boolean',
        'is_premium' => 'boolean',
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'order' => 'integer',
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (GalleryImage $i) => $i->created_date ??= now());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : '';
    }
}
