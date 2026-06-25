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
        <h1 class="auth-title" data-es="Inicia sesión" data-en="Sign in">Sign in</h1>

        @foreach (['success','warning','error'] as $k)
            @if (session($k))
                <div class="alert alert-{{ $k }}">{{ session($k) }}</div>
            @endif
        @endforeach

        <form action="" method="POST" novalidate class="auth-form">
            @csrf
            <div class="auth-field">
                <label data-es="Usuario o email" data-en="Username or email">Username or email</label>
                <input name="username" type="text" id="username_id" placeholder="Your name or email" data-es="Tu nombre o email" data-en="Your name or email" value="{{ old('username') }}">
                <p class="auth-error">@error('username')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div class="auth-field">
                <label data-es="Contraseña" data-en="Password">Password</label>
                <input name="password" type="password" id="password_id" placeholder="Your password" data-es="Tu contraseña" data-en="Your password">
                <p class="auth-error">@error('password')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <button type="submit" class="auth-submit" data-es="Iniciar sesión" data-en="Sign in">Sign in</button>
        </form>

        <p class="auth-alt"><span data-es="¿No tienes cuenta?" data-en="Don't have an account?">Don't have an account?</span> <a href="{{ route('user_profile.register_user') }}" data-es="Regístrate" data-en="Sign up">Sign up</a></p>
    </div>
</section>
@endsection
