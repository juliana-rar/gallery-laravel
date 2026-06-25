<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Global, single-row site configuration (always pk = 1). Mirrors the Django
 * SiteSettings singleton, including the `load()` get-or-create helper.
 */
class SiteSettings extends Model
{
    protected $table = 'site_settings';

    public $timestamps = false;

    protected $guarded = [];

    protected $attributes = [
        'site_title' => 'Sigfrid',
        'accent_color' => '#c2a878',
        'nav_blogs' => 'Eportfolios',
        'nav_miscellany' => 'Tips',
        'nav_gallery' => 'Galería',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }

    public function save(array $options = [])
    {
        $this->id = 1;

        return parent::save($options);
    }

    /** Return the public URL for one of the file/image columns (or '' if empty). */
    public function url(string $field): string
    {
        return $this->{$field} ? Storage::disk('public')->url($this->{$field}) : '';
    }
}
