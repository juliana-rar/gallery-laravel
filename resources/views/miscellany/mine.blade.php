@extends('layouts.app')

@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/miscellany/mine.css') }}">
@endpush

@section('content')
<section class="my-events">
    <header class="me-head">
        <div>
            <p class="me-eyebrow" data-es="Tu colección" data-en="Your collection">Your collection</p>
            <h1 class="me-title">{{ $site_settings->nav_miscellany ?: 'Tips' }}</h1>
        </div>
        <div class="me-actions-head">
            <a class="me-btn--ghost" href="{{ route('miscellany.manage_miscellany_categories') }}">
                <i class="fa-solid fa-tags"></i> <span data-es="Categorías" data-en="Categories">Categories</span>
            </a>
            <a class="me-add" href="{{ route('miscellany.add_miscellany') }}">
                <i class="fa-solid fa-plus"></i> <span data-es="Añadir" data-en="Add">Add</span> {{ $site_settings->nav_miscellany ?: 'Tip' }}
            </a>
        </div>
    </header>

    @if ($events)
    <p class="me-reorder-hint"><i class="fa-solid fa-up-down-left-right"></i> <span data-es="Arrastra el icono de cada pieza para cambiar el orden en que se ve en" data-en="Drag each piece's handle to change the order it appears in">Drag each piece's handle to change the order it appears in</span> {{ $site_settings->nav_miscellany ?: 'la miscelánea' }}.</p>
    @endif

    <div class="me-grid me-grid--reorder" data-reorder-url="{{ route('miscellany.reorder_miscellany') }}" data-csrf="{{ csrf_token() }}">
        @forelse ($events as $event)
        <article class="me-card" data-id="{{ $event->id }}">
            <span class="me-move" draggable="true" title="Arrastra para reordenar"><i class="fa-solid fa-up-down-left-right"></i></span>
            <a class="me-thumb" href="{{ route('miscellany.miscellany_details', $event->slug) }}">
                @if ($event->video)
                <video src="{{ $event->video_url }}" muted loop playsinline preload="metadata"></video>
                <span class="me-play"><i class="fa-solid fa-play"></i></span>
                @elseif ($event->image)
                <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
                @else
                <img src="{{ asset('default_event_image.jpg') }}" alt="{{ $event->title }}">
                @endif
            </a>
            <div class="me-body">
                <h3>{{ \Illuminate\Support\Str::limit($event->title, 40) }}</h3>
                <div class="me-actions">
                    <a href="{{ route('miscellany.update_miscellany', $event->slug) }}" title="Editar"><i class="fa fa-edit"></i></a>
                    <a href="?delete={{ $event->id }}" class="me-del" title="Eliminar"
                       onclick="return confirm('¿Eliminar «{{ $event->title }}»?');"><i class="fa fa-trash"></i></a>
                </div>
            </div>
        </article>
        @empty
        <p class="me-empty"><span data-es="Todavía no has publicado nada." data-en="You haven't published anything yet.">You haven't published anything yet.</span> <a href="{{ route('miscellany.add_miscellany') }}" data-es="Añade el primero" data-en="Add the first one">Add the first one</a>.</p>
        @endforelse
    </div>
</section>

<script>
    // Reordenar piezas por arrastre (Mi miscelánea) — guarda el orden de /miscellany
    (function () {
        const grid = document.querySelector('.me-grid--reorder');
        if (!grid) return;
        const url = grid.dataset.reorderUrl;
        const csrf = grid.dataset.csrf;
        let dragEl = null;

        grid.querySelectorAll('img, video, a').forEach(el => el.setAttribute('draggable', 'false'));

        grid.querySelectorAll('.me-move').forEach(function (handle) {
            const card = handle.closest('.me-card');
            handle.addEventListener('dragstart', function (e) {
                dragEl = card;
                card.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                try { e.dataTransfer.setData('text/plain', card.dataset.id); } catch (err) {}
                try { e.dataTransfer.setDragImage(card, 30, 30); } catch (err) {}
            });
            handle.addEventListener('dragend', function () {
                if (!dragEl) return;
                dragEl.classList.remove('dragging');
                dragEl = null;
                saveOrder();
            });
        });

        grid.querySelectorAll('.me-card').forEach(function (card) {
            card.addEventListener('dragover', function (e) {
                if (!dragEl || card === dragEl) return;
                e.preventDefault();
                const box = card.getBoundingClientRect();
                const after = (e.clientY - box.top) / box.height > 0.5
                           || (e.clientX - box.left) / box.width > 0.5;
                if (after) card.after(dragEl); else card.before(dragEl);
            });
        });

        function saveOrder() {
            const ids = Array.from(grid.querySelectorAll('.me-card')).map(c => c.dataset.id);
            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'order=' + ids.join(',')
            }).catch(() => {});
        }
    })();
</script>
@endsection
