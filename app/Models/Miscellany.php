<?php

namespace App\Models;

use App\Support\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Miscellany extends Model
{
    use GeneratesUniqueSlug;

    protected $table = 'miscellanies';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'title_en', 'slug',
        'image', 'video', 'description', 'description_en', 'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MiscellanyCategory::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : '';
    }

    public function getVideoUrlAttribute(): string
    {
        return $this->video ? Storage::disk('public')->url($this->video) : '';
    }
}
