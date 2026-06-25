<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Follow extends Model
{
    protected $fillable = ['followed_id', 'followed_by_id', 'muted'];

    public $timestamps = false;

    protected $casts = [
        'muted' => 'boolean',
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (Follow $follow) => $follow->created_date ??= now());
    }

    public function followed(): BelongsTo
    {
        return $this->belongsTo(User::class, 'followed_id');
    }

    public function followedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'followed_by_id');
    }
}
