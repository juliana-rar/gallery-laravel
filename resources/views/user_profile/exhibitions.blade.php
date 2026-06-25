@extends('layouts.app')

@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/exhibitions.css') }}">
@endpush

@section('content')
<section class="exh">
    @if($site_settings->url('exhibitions_hero_image'))
    <div class="exh-hero">
        <img class="exh-hero-img" src="{{ $site_settings->url('exhibitions_hero_image') }}" alt="">
    </div>
    @endif

    <header class="exh-head">
        <p class="exh-eyebrow" data-es="Agenda" data-en="Schedule">Schedule</p>
        <h1 data-es="Exhibiciones" data-en="Exhibitions">Exhibitions</h1>
        <p class="exh-sub" data-es="Próximas muestras y fechas señaladas" data-en="Upcoming shows and key dates">Upcoming shows and key dates</p>
        <span class="exh-rule"></span>
    </header>

    <div class="exh-layout">
        <!-- Calendario grande -->
        <div class="exh-cal">
            <div class="exh-toolbar">
                <a class="exh-navbtn" href="{{ route('user_profile.exhibitions') }}?year={{ $prev_year }}&month={{ $prev_month }}" aria-label="Mes anterior"><i class="fa-solid fa-chevron-left"></i></a>
                <h2><span data-es="{{ $month_name }}" data-en="{{ $month_name_en }}">{{ $month_name_en }}</span> <span>{{ $year }}</span></h2>
                <a class="exh-navbtn" href="{{ route('user_profile.exhibitions') }}?year={{ $next_year }}&month={{ $next_month }}" aria-label="Mes siguiente"><i class="fa-solid fa-chevron-right"></i></a>
            </div>

            <div class="exh-grid exh-weekdays">
                @foreach($weekdays as $wd)<div class="exh-wd" data-es="{{ $wd['es'] }}" data-en="{{ $wd['en'] }}">{{ $wd['en'] }}</div>@endforeach
            </div>

            @foreach($weeks as $week)
            <div class="exh-grid exh-week">
                @foreach($week as $cell)
                <div class="exh-cell{{ !$cell['in_month'] ? ' is-out' : '' }}{{ $cell['is_today'] ? ' is-today' : '' }}{{ count($cell['items']) ? ' has-event' : '' }}">
                    <span class="exh-daynum">{{ $cell['day'] }}</span>
                    @foreach($cell['items'] as $ex)
                    <a class="exh-chip" href="#exh-{{ $ex->id }}" title="{{ $ex->title }}@if($ex->location) · {{ $ex->location }}@endif" data-es="{{ $ex->title }}" data-en="{{ $ex->title_en ?: $ex->title }}">
                        {{ $ex->title_en ?: $ex->title }}
                    </a>
                    @endforeach
                </div>
                @endforeach
            </div>
            @endforeach
        </div>

        <!-- Próximas exhibiciones -->
        <aside class="exh-upcoming">
            <h3 data-es="Próximas" data-en="Upcoming">Upcoming</h3>
            @forelse($upcoming as $ex)
            <article class="exh-card" id="exh-{{ $ex->id }}">
                <div class="exh-date">
                    <span class="exh-d">{{ $ex->start_date->format('d') }}</span>
                    <span class="exh-m">{{ $ex->start_date->format('m/Y') }}</span>
                </div>
                <div class="exh-info">
                    <h4 data-es="{{ $ex->title }}" data-en="{{ $ex->title_en ?: $ex->title }}">{{ $ex->title_en ?: $ex->title }}</h4>
                    @if($ex->location)<p class="exh-loc"><i class="fa-solid fa-location-dot"></i> <span data-es="{{ $ex->location }}" data-en="{{ $ex->location_en ?: $ex->location }}">{{ $ex->location_en ?: $ex->location }}</span></p>@endif
                    <p class="exh-range">
                        {{ $ex->start_date->format('d/m/Y') }}@if($ex->end_date) — {{ $ex->end_date->format('d/m/Y') }}@endif
                    </p>
                    @if($ex->description)<p class="exh-desc"><span class="lang-es">{{ $ex->description }}</span><span class="lang-en">@if($ex->description_en){{ $ex->description_en }}@else{{ $ex->description }}@endif</span></p>@endif
                    @if($ex->url)<a class="exh-link" href="{{ $ex->url }}" target="_blank" rel="noopener"><span data-es="Más información" data-en="More info">More info</span> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>@endif
                </div>
            </article>
            @empty
            <p class="exh-empty" data-es="No hay exhibiciones programadas por ahora." data-en="No exhibitions scheduled for now.">No exhibitions scheduled for now.</p>
            @endforelse
        </aside>
    </div>
</section>
@endsection
