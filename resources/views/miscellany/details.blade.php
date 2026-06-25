@extends('layouts.app')
@push('extra_css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/miscellany/details.css') }}">
@endpush
@section('content')
<!-- Títol fora de la targeta -->
<div class="event_details_title" data-es="{{ $event->title }}" data-en="{{ $event->title_en ?: $event->title }}">
    {{ $event->title_en ?: $event->title }}
</div>

<section class="event_details">
    <article>
        <div>
            @if ($event->video)
            <video src="{{ $event->video_url }}" controls loop playsinline preload="metadata" style="width:100%;height:auto;display:block;">
            </video>
            @elseif ($event->image)
            <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
            @endif
        </div>
        <div>
            <span data-es="{{ $event->category->title }}" data-en="{{ $event->category->title_en ?: $event->category->title }}">{{ $event->category->title_en ?: $event->category->title }}</span>
            <p><span class="lang-es">{!! $event->description !!}</span><span class="lang-en">@if ($event->description_en){!! $event->description_en !!}@else{!! $event->description !!}@endif</span></p>




        </div>
    </article>
</section>
@endsection
