<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Set the saved language before first paint so CSS .lang-* rules apply with no flash. --}}
    <script>(function(){try{var l=localStorage.getItem('site-lang')==='es'?'es':'en';document.documentElement.setAttribute('lang',l);}catch(e){}})();</script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $site_settings->site_title ?: 'Sigfrid' }}</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $site_settings->url('favicon') ?: 'https://i.ibb.co/XWXdqFc/LOGO.png' }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    @stack('extra_css')
</head>
    <style>
        /* Accent colour chosen from Profile -> Settings (applies site-wide) */
        :root {
            --accent: {{ $site_settings->accent_color ?: '#c2a878' }};
        }
        html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            max-width: 100%;
        }
        html {
            min-height: 100%;
            background: #030303 no-repeat;
            background-attachment: fixed;
        }
        body {
            background: transparent;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            opacity: 1;
            transition: opacity 0.55s ease;
        }
        body.page-leaving {
            opacity: 0;
        }
        /* Language blocks (Mechanism B): show only the active language. */
        html[lang="en"] .lang-es { display: none !important; }
        html[lang="es"] .lang-en { display: none !important; }
    </style>
<body>

    @include('partials.header')

    @yield('content')

    @unless (request()->routeIs('core.home'))
        @include('components.home_component1')
        @include('partials.footer')
    @endunless

    @include('partials.scripts')
    @stack('scripts')

    @include('partials.lang')

</body>
</html>
