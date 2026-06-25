<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;

class HomeController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function biografia()
    {
        $featuredPhotos = GalleryImage::where('is_featured', true)
            ->where('is_public', true)
            ->orderBy('order')
            ->orderByDesc('created_date')
            ->get();

        return view('biografia', ['featured_photos' => $featuredPhotos]);
    }
}
