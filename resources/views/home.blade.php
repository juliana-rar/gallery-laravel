@extends('layouts.app')

@push('extra_css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
@endpush

@section('content')

<a class="site-logo home-logo" href="{{ route('core.home') }}" aria-label="Inicio">
    <img src="@if($site_settings->url('home_logo')){{ $site_settings->url('home_logo') }}@else{{ asset('dessign/logo.jpeg') }}@endif" alt="{{ $site_settings->site_title ?: 'Logo' }}">
</a>

@include('components.herophotos')

@if($site_settings->hero_text)
<section class="hero-desc">
    <div class="hero-desc-text"><span class="lang-es">{!! nl2br(e($site_settings->hero_text)) !!}</span><span class="lang-en">@if($site_settings->hero_text_en){!! nl2br(e($site_settings->hero_text_en)) !!}@else{!! nl2br(e($site_settings->hero_text)) !!}@endif</span></div>
</section>
@endif

@endsection
