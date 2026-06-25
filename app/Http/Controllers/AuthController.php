<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /** Email-based login (the form field is called "username" but holds an email). */
    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('core.home');
        }

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ]);

            $ok = Auth::attempt([
                'email' => $data['username'],
                'password' => $data['password'],
            ]);

            if ($ok) {
                $request->session()->regenerate();

                return redirect()->route('core.home');
            }

            return back()->with('warning', 'Wrong credentials')->withInput();
        }

        return view('user_profile.login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user_profile.login');
    }

    public function register(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('core.home');
        }

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'username' => ['required', 'string', 'max:150', Rule::unique('users', 'username')],
                'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
                'password' => ['required', 'string', 'same:confirm_password'],
            ], [
                'username.unique' => 'A user with that name already exists',
                'email.unique' => 'A user with that email already exists',
                'password.same' => 'Passwords do not match',
            ]);

            User::create([
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);

            return redirect()->route('user_profile.login')
                ->with('success', 'Registration successful');
        }

        return view('user_profile.registration');
    }
}
