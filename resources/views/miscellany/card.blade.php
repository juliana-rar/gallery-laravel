<article class="ev-piece">
    <a href="{{ route('miscellany.miscellany_details', $event->slug) }}">
        <div class="ev-media">
            @if ($event->video)
                <video src="{{ $event->video_url }}" muted loop playsinline preload="metadata"></video>
                <span class="ev-type" title="Vídeo"><i class="fa-solid fa-play"></i></span>
            @elseif ($event->image)
                <img src="{{ $event->image_url }}" alt="{{ $event->title }}" loading="lazy">
            @else
                <img src="{{ asset('images/placeholder-event.jpg') }}" alt="{{ $event->title }}" loading="lazy">
            @endif
            <span class="ev-overlay">
                @if (!($hide_category ?? null) && $event->category)<span class="ev-cat" data-es="{{ $event->category->title }}" data-en="{{ $event->category->title_en ?: $event->category->title }}">{{ $event->category->title_en ?: $event->category->title }}</span>@endif
                <h4 data-es="{{ $event->title }}" data-en="{{ $event->title_en ?: $event->title }}">{{ $event->title_en ?: $event->title }}</h4>
            </span>
        </div>
    </a>
</article>
