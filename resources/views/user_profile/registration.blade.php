@extends('layouts.app')
@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/user_profile/login.css') }}">
@endpush
@section('content')
<section class="auth">
    <div class="auth-card">
        <p class="auth-eyebrow">{{ $site_settings->site_title ?: 'Sigfrid' }}</p>
        <h1 class="auth-title" data-es="Crea tu cuenta" data-en="Create your account">Create your account</h1>

        <form id="register-form" action="" method="POST" novalidate class="auth-form">
            @csrf

            <div class="auth-field">
                <label data-es="Usuario" data-en="Username">Username</label>
                <input name="username" value="{{ old('username') }}" type="text" placeholder="Your username" data-es="Tu nombre de usuario" data-en="Your username">
                <p class="auth-error">@error('username')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div class="auth-field">
                <label data-es="Email" data-en="Email">Email</label>
                <input name="email" value="{{ old('email') }}" type="email" placeholder="Your email" data-es="Tu email" data-en="Your email">
                <p class="auth-error">@error('email')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div class="auth-field">
                <label data-es="Contraseña" data-en="Password">Password</label>
                <input name="password" type="password" placeholder="Your password" data-es="Tu contraseña" data-en="Your password">
                <p class="auth-error">@error('password')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div class="auth-field">
                <label data-es="Confirmar contraseña" data-en="Confirm password">Confirm password</label>
                <input name="confirm_password" type="password" placeholder="Repeat your password" data-es="Repite tu contraseña" data-en="Repeat your password">
                <p class="auth-error">@error('confirm_password')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <button type="submit" class="auth-submit" data-es="Registrarse" data-en="Sign up">Sign up</button>
        </form>

        <p class="auth-alt"><span data-es="¿Ya tienes cuenta?" data-en="Already have an account?">Already have an account?</span> <a href="{{ route('user_profile.login') }}" data-es="Inicia sesión" data-en="Sign in">Sign in</a></p>
    </div>
</section>
@endsection
