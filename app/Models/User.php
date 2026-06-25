<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'profile_image',
        'is_staff',
        'is_superuser',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_staff' => 'boolean',
            'is_superuser' => 'boolean',
            'is_active' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class);
    }

    public function heroPhotos(): HasMany
    {
        return $this->hasMany(HeroPhoto::class);
    }

    public function miscellanies(): HasMany
    {
        return $this->hasMany(Miscellany::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** Follow rows where this user is the one being followed. */
    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'followed_id');
    }

    public function getProfilePictureUrlAttribute(): string
    {
        return $this->profile_image
            ? Storage::disk('public')->url($this->profile_image)
            : '';
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
