<?php

namespace App\Http\Controllers;

use App\Models\SiteSettings;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function profile(Request $request)
    {
        $account = Auth::user();

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'first_name' => 'nullable|string|max:150',
                'last_name' => 'nullable|string|max:150',
                'username' => ['required', 'string', 'max:150', Rule::unique('users', 'username')->ignore($account->id)],
                'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($account->id)],
            ], [
                'username.unique' => 'A user with that name already exists',
                'email.unique' => 'A user with that email already exists',
            ]);

            $account->fill($validated);

            // Optional password change (new_password + confirm_password).
            $new = $request->input('new_password');
            $confirm = $request->input('confirm_password');
            if ($new || $confirm) {
                if ($new !== $confirm) {
                    return back()->withErrors(['new_password' => 'Passwords do not match'])->withInput();
                }
                $account->password = bcrypt($new);
            }

            $account->save();

            return redirect()->route('user_profile.profile')
                ->with('success', 'Profile has been updated successfully');
        }

        return view('user_profile.profile', ['account' => $account]);
    }

    public function changeProfilePicture(Request $request)
    {
        $request->validate(['profile_image' => 'required|image']);

        $user = Auth::user();
        $path = $request->file('profile_image')->store('profile_images', 'public');
        $user->profile_image = $path;
        $user->save();

        return redirect()->route('user_profile.profile')
            ->with('success', 'Profile image updated successfully');
    }

    public function viewUserInformation(Request $request, string $username)
    {
        $account = User::where('username', $username)->firstOrFail();
        $following = false;
        $muted = null;

        if (Auth::check()) {
            if (Auth::id() === $account->id) {
                return redirect()->route('user_profile.profile');
            }

            $follow = $account->followers()
                ->where('followed_by_id', Auth::id())
                ->first();

            if ($follow) {
                $following = true;
                $muted = (bool) $follow->muted;
            }
        }

        return view('user_profile.user_information', [
            'account' => $account,
            'following' => $following,
            'muted' => $muted,
        ]);
    }

    public function siteConfig()
    {
        return view('user_profile.site_config');
    }

    public function updateSiteSettings(Request $request)
    {
        $s = SiteSettings::current();

        if ($title = trim((string) $request->input('site_title'))) {
            $s->site_title = $title;
        }
        foreach (['favicon', 'hero_video', 'home_logo', 'footer_signature'] as $file) {
            if ($request->hasFile($file)) {
                $s->{$file} = $request->file($file)->store('site', 'public');
            }
        }
        $s->hero_text = $request->input('hero_text', '');
        $s->hero_text_en = $request->input('hero_text_en', '');

        if ($v = trim((string) $request->input('nav_blogs'))) {
            $s->nav_blogs = $v;
        }
        if ($v = trim((string) $request->input('nav_miscellany'))) {
            $s->nav_miscellany = $v;
        }
        if ($v = trim((string) $request->input('nav_gallery'))) {
            $s->nav_gallery = $v;
        }
        $s->nav_blogs_en = trim((string) $request->input('nav_blogs_en'));
        $s->nav_miscellany_en = trim((string) $request->input('nav_miscellany_en'));
        $s->nav_gallery_en = trim((string) $request->input('nav_gallery_en'));

        if ($color = trim((string) $request->input('accent_color'))) {
            $s->accent_color = $color;
        }
        $s->instagram_url = trim((string) $request->input('instagram_url'));
        $s->tiktok_url = trim((string) $request->input('tiktok_url'));
        $s->save();

        return redirect()->route('user_profile.site_config')
            ->with('success', 'Configuración actualizada');
    }
}
