<?php

namespace App\Providers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\HeroPhoto;
use App\Models\SiteSettings;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Port of the three Django context processors (gallery, herophotos,
        // user_profile.site_settings): inject these into every template.
        View::composer('*', function ($view) {
            // Guard so `artisan migrate` works before tables exist.
            if (! Schema::hasTable('site_settings')) {
                $view->with([
                    'site_settings' => new SiteSettings(),
                    'gallery_images' => collect(),
                    'gallery_categories' => collect(),
                    'hero_photos' => collect(),
                ]);

                return;
            }

            $view->with([
                'site_settings' => SiteSettings::current(),
                'gallery_images' => GalleryImage::orderBy('order')
                    ->orderByDesc('created_date')->limit(12)->get(),
                'gallery_categories' => GalleryCategory::all(),
                'hero_photos' => HeroPhoto::where('is_active', true)->limit(8)->get(),
            ]);
        });
    }
}
