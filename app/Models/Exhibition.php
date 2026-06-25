<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    protected $fillable = [
        'title', 'title_en', 'location', 'location_en',
        'start_date', 'end_date', 'description', 'description_en', 'url',
    ];

    public $timestamps = false;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (Exhibition $ex) => $ex->created_date ??= now());
    }

    /** Last day of the show: the end date if set, otherwise the start date. */
    public function getLastDayAttribute()
    {
        return $this->end_date ?: $this->start_date;
    }
}
