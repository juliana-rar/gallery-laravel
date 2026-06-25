<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/components/herophotos.css') }}">

<section class="herophotos" id="heroPhotos">
    <video class="hp-video" autoplay muted loop playsinline preload="auto">
        <source src="@if($site_settings->url('hero_video')){{ $site_settings->url('hero_video') }}@else{{ asset('dessign/exilium-video.mp4') }}@endif" type="video/mp4">
    </video>
    <div class="hp-overlay"></div>
</section>
