<?php

namespace App\Http\Controllers;

use App\Models\BioPhoto;
use App\Models\GalleryImage;
use App\Models\SiteSettings;
use Illuminate\Http\Request;

class BioController extends Controller
{
    public function manage()
    {
        $featured = GalleryImage::where('is_featured', true)
            ->orderBy('order')
            ->orderByDesc('created_date')
            ->get();

        return view('user_profile.bio_manage', ['featured_images' => $featured]);
    }

    public function update(Request $request)
    {
        $s = SiteSettings::current();
        $s->bio_text = $request->input('bio_text', '');
        $s->bio_text_en = $request->input('bio_text_en', '');
        if ($request->hasFile('bio_photo')) {
            $s->bio_photo = $request->file('bio_photo')->store('site', 'public');
        }
        if ($request->hasFile('bio_video')) {
            $s->bio_video = $request->file('bio_video')->store('site', 'public');
        }
        $s->save();

        return redirect()->route('user_profile.bio_manage')->with('success', 'Biografía actualizada');
    }

    public function addPhoto(Request $request)
    {
        if ($request->hasFile('image')) {
            BioPhoto::create([
                'image' => $request->file('image')->store('bio', 'public'),
                'caption' => trim((string) $request->input('caption')),
            ]);

            return redirect()->route('user_profile.bio_manage')
                ->with('success', 'Foto añadida al contenido destacado');
        }

        return redirect()->route('user_profile.bio_manage');
    }

    public function deletePhoto(int $pk)
    {
        BioPhoto::findOrFail($pk)->delete();

        return redirect()->route('user_profile.bio_manage')->with('success', 'Foto eliminada');
    }
}
