@extends('layouts.app')
@push('extra_css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/miscellany/list.css') }}">
@endpush
@section('content')
<section class="eventss art-list">
    <header class="al-head">
        @if ($category)<p class="al-eyebrow" data-es="Colección" data-en="Collection">Collection</p>@endif
        <h1 class="al-title">@if ($category)<span data-es="{{ $category->title }}" data-en="{{ $category->title_en ?: $category->title }}">{{ $category->title_en ?: $category->title }}</span>@else<span data-es="{{ $site_settings->nav_miscellany ?: 'Tips' }}" data-en="{{ $site_settings->nav_miscellany_en ?: 'Tips' }}">{{ $site_settings->nav_miscellany_en ?: 'Tips' }}</span>@endif</h1>
        <span class="al-rule"></span>
    </header>

    @if ($categories)
    <nav class="bl-filters">
        <a href="{{ route('miscellany.miscellany_list') }}" class="{{ ! $active_slug ? 'active' : '' }}" data-es="Todas" data-en="All">All</a>
        @foreach ($categories as $cat)
        <a href="{{ route('miscellany.category_miscellany', $cat->slug) }}" class="{{ $active_slug == $cat->slug ? 'active' : '' }}"><span data-es="{{ $cat->title }}" data-en="{{ $cat->title_en ?: $cat->title }}">{{ $cat->title_en ?: $cat->title }}</span> <span>{{ $cat->items_count }}</span></a>
        @endforeach
    </nav>
    @endif

    <!-- Muro misceláneo: imágenes y vídeos en rejilla uniforme -->
    <div class="ev-grid">
        @forelse ($events as $event)
        @include('miscellany.card', ['event' => $event, 'hide_category' => $category])
        @empty
        <p class="al-empty" data-es="Todavía no hay piezas publicadas." data-en="No pieces published yet.">No pieces published yet.</p>
        @endforelse
    </div>

    @if ($events->hasPages())
    <div class="ev-pagination">
        @if ($events->onFirstPage())@else<a href="?page={{ $events->currentPage() - 1 }}"><i class="fa-solid fa-arrow-left"></i></a>@endif
        <span>{{ $events->currentPage() }} / {{ $events->lastPage() }}</span>
        @if ($events->hasMorePages())<a href="?page={{ $events->currentPage() + 1 }}"><i class="fa-solid fa-arrow-right"></i></a>@endif
    </div>
    @endif
</section>

<script>
    (function () {
        const grid = document.querySelector('.ev-grid');
        if (!grid) return;
        const pieces = Array.from(grid.querySelectorAll('.ev-piece'));

        // --- Masonry que respeta el orden: cada pieza ocupa N filas según su altura ---
        function rowUnit() {
            const cs = getComputedStyle(grid);
            const row = parseFloat(cs.getPropertyValue('grid-auto-rows')) || 8;
            const gap = parseFloat(cs.getPropertyValue('row-gap')) || 0;
            return { row, gap };
        }
        function resize(piece, unit) {
            const media = piece.querySelector('.ev-media');
            if (!media) return;
            const h = media.getBoundingClientRect().height;
            if (!h) return;
            const span = Math.ceil((h + unit.gap) / (unit.row + unit.gap));
            piece.style.gridRowEnd = 'span ' + span;
        }
        function layout() {
            const unit = rowUnit();
            pieces.forEach(p => resize(p, unit));
        }

        // Recalcular cuando cada medio carga (la altura natural no se sabe antes)
        pieces.forEach(function (p) {
            const img = p.querySelector('img');
            const video = p.querySelector('video');
            if (img) {
                if (img.complete) { /* ya cargada */ }
                else img.addEventListener('load', layout);
                img.addEventListener('error', layout);
            }
            if (video) {
                video.addEventListener('loadedmetadata', layout);
            }
        });

        let raf;
        window.addEventListener('resize', function () {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(layout);
        });
        window.addEventListener('load', layout);
        layout();

        // --- Reproducir el vídeo al pasar el cursor (ligero, sin autoplay masivo) ---
        grid.querySelectorAll('.ev-media video').forEach(function (v) {
            const tile = v.closest('.ev-piece');
            if (!tile) return;
            tile.addEventListener('mouseenter', function () { v.play().catch(function () {}); });
            tile.addEventListener('mouseleave', function () {
                v.pause();
                try { v.currentTime = 0; } catch (e) {}
            });
        });
    })();
</script>
@endsection
