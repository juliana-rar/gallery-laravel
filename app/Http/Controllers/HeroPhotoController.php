<?php

namespace App\Http\Controllers;

use App\Models\HeroPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HeroPhotoController extends Controller
{
    public function manage(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'image' => 'required|image',
                'title' => 'nullable|string|max:200',
                'title_en' => 'nullable|string|max:200',
                'subtitle' => 'nullable|string|max:300',
                'subtitle_en' => 'nullable|string|max:300',
            ]);

            HeroPhoto::create([
                'user_id' => Auth::id(),
                'title' => (string) $request->input('title'),
                'title_en' => (string) $request->input('title_en'),
                'subtitle' => (string) $request->input('subtitle'),
                'subtitle_en' => (string) $request->input('subtitle_en'),
                'image' => $request->file('image')->store('hero_photos', 'public'),
                'order' => (int) $request->input('order', 0),
            ]);

            return redirect()->route('herophotos.manage')->with('success', 'Foto añadida al hero');
        }

        return view('herophotos.manage', ['photos' => HeroPhoto::all()]);
    }

    public function toggle(int $pk)
    {
        $photo = HeroPhoto::findOrFail($pk);
        $photo->is_active = ! $photo->is_active;
        $photo->save();

        return redirect()->route('herophotos.manage');
    }

    public function destroy(int $pk)
    {
        HeroPhoto::findOrFail($pk)->delete();

        return redirect()->route('herophotos.manage')->with('success', 'Foto eliminada');
    }
}
