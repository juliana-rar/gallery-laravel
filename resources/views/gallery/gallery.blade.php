@extends('layouts.app')

@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/gallery/gallery.css') }}">
@endpush

@section('content')
<section class="art-gallery">

    <header class="ag-header">
        <p class="ag-eyebrow" data-es="Colección de obra" data-en="The collection">The collection</p>
        <h1>@if ($category)<span data-es="{{ $category->title }}" data-en="{{ $category->title_en ?: $category->title }}">{{ $category->title_en ?: $category->title }}</span>@elseif ($mine)<span data-es="Mi {{ $site_settings->nav_gallery ?: 'Galería' }}" data-en="My {{ $site_settings->nav_gallery_en ?: 'Gallery' }}">My {{ $site_settings->nav_gallery_en ?: 'Gallery' }}</span>@else<span data-es="{{ $site_settings->nav_gallery ?: 'Galería' }}" data-en="{{ $site_settings->nav_gallery_en ?: 'Gallery' }}">{{ $site_settings->nav_gallery_en ?: 'Gallery' }}</span>@endif</h1>
        <p class="ag-sub">
            @if ($category){{ $total_count }} <span data-es="obra{{ $total_count == 1 ? '' : 's' }} en esta colección" data-en="work{{ $total_count == 1 ? '' : 's' }} in this collection">work{{ $total_count == 1 ? '' : 's' }} in this collection</span>
            @else<span data-es="Una selección de pinturas originales" data-en="A selection of original paintings">A selection of original paintings</span>@endif
        </p>

        <!-- Buscador de obras por texto -->
        <form class="ag-search" method="get" action="{{ route('gallery.gallery_list') }}" role="search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by title, technique, paper size…" data-es="Buscar obra por título, técnica, tamaño de papel…" data-en="Search by title, technique, paper size…" aria-label="Buscar obras">
            @if ($q)<a class="ag-search-clear" href="{{ route('gallery.gallery_list') }}" title="Limpiar">&times;</a>@endif
            <button type="submit" data-es="Buscar" data-en="Search">Search</button>
        </form>

        @if ($q)
        <p class="ag-sub">{{ $total_count }} <span data-es="resultado{{ $total_count == 1 ? '' : 's' }} para" data-en="result{{ $total_count == 1 ? '' : 's' }} for">result{{ $total_count == 1 ? '' : 's' }} for</span> «{{ $q }}»</p>
        @endif

        <!-- Filtros por colección — justo debajo del título -->
        <nav class="ag-filters">
            <a href="{{ route('gallery.gallery_list') }}" class="{{ (! $active_slug && ! $mine) ? 'active' : '' }}" data-es="Todas" data-en="All">All</a>
            @foreach ($categories as $cat)
            <a href="{{ route('gallery.category_gallery', $cat->slug) }}" class="{{ $active_slug == $cat->slug ? 'active' : '' }}">
                <span data-es="{{ $cat->title }}" data-en="{{ $cat->title_en ?: $cat->title }}">{{ $cat->title_en ?: $cat->title }}</span> <span>{{ $cat->images_count }}</span>
            </a>
            @endforeach
        </nav>

        <span class="ag-rule"></span>
        @if ($mine)
        <div class="ag-head-actions">
            <a class="ag-btn-ghost" href="{{ route('gallery.manage_gallery_categories') }}"><i class="fa-solid fa-tags"></i> <span data-es="Categorías" data-en="Categories">Categories</span></a>
            <a class="ag-upload" href="{{ route('gallery.add_image') }}"><i class="fa-solid fa-plus"></i> <span data-es="Añadir obra" data-en="Add work">Add work</span></a>
        </div>
        @endif
    </header>


    @if ($mine && count($images))
    <p class="ag-reorder-hint"><i class="fa-solid fa-up-down-left-right"></i> <span data-es="Arrastra el icono de cada obra para cambiar su posición." data-en="Drag each work's handle to change its position.">Drag each work's handle to change its position.</span></p>
    @endif

    <!-- Pared de obras -->
    <div class="ag-wall{{ $mine ? ' ag-wall--reorder' : '' }}" @if ($mine) data-reorder-url="{{ route('gallery.reorder_gallery') }}" data-csrf="{{ csrf_token() }}" @endif>
        @forelse ($images as $image)
        <figure class="ag-piece{{ ($mine && ! $image->is_public) ? ' ag-piece--hidden' : '' }}" data-id="{{ $image->id }}">
            <a href="{{ route('gallery.image_details', $image->slug) }}" class="ag-frame">
                <span class="ag-canvas">
                    <img src="{{ $image->image_url }}" alt="{{ $image->title }}" loading="lazy">
                    @if ($image->is_premium)<span class="ag-premium"><i class="fa-solid fa-crown"></i> Premium</span>@endif
                    <span class="ag-hover">
                        <span class="ag-hover-inner">
                            @if (! $category && $image->category)<span class="ag-hover-cat" data-es="{{ $image->category->title }}" data-en="{{ $image->category->title_en ?: $image->category->title }}">{{ $image->category->title_en ?: $image->category->title }}</span>@endif
                            <span class="ag-hover-view"><span data-es="Ver obra" data-en="View work">View work</span> <i class="fa-solid fa-arrow-right"></i></span>
                        </span>
                    </span>
                </span>
                @if (auth()->check() && $image->user_id == auth()->id())
                <span class="ag-piece-tools">
                    @if ($mine)<span class="ag-tool ag-tool-move" draggable="true" title="Arrastra para reordenar"><i class="fa-solid fa-up-down-left-right"></i></span>@endif
                    @if ($mine)
                    <span class="ag-tool{{ ! $image->is_public ? ' ag-tool-hidden' : '' }}"
                          title="{{ $image->is_public ? 'Ocultar de la galería' : 'Mostrar en la galería' }}"
                          onclick="event.preventDefault(); event.stopPropagation(); window.location='{{ route('gallery.toggle_visibility', $image->id) }}';">
                        <i class="fa-solid {{ $image->is_public ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                    </span>
                    @endif
                    <span class="ag-tool" title="Editar obra"
                          onclick="event.preventDefault(); event.stopPropagation(); window.location='{{ route('gallery.edit_image', $image->id) }}';">
                        <i class="fa-solid fa-pen"></i>
                    </span>
                    <span class="ag-tool ag-tool-del" title="Eliminar obra"
                          onclick="event.preventDefault(); event.stopPropagation(); if(confirm('¿Eliminar «{{ $image->title }}»?')) window.location='{{ route('gallery.delete_image', $image->id) }}';">
                        <i class="fa-solid fa-trash"></i>
                    </span>
                </span>
                @endif
            </a>
            <figcaption>
                <h3 data-es="{{ $image->title }}" data-en="{{ $image->title_en ?: $image->title }}">{{ $image->title_en ?: $image->title }}</h3>
                <p>
                    @if ($image->technique)<span data-es="{{ $image->technique }}" data-en="{{ $image->technique_en ?: $image->technique }}">{{ $image->technique_en ?: $image->technique }}</span>@endif
                    @if ($image->year) · {{ $image->year }}@endif
                </p>
            </figcaption>
        </figure>
        @empty
        @if ($q)
        <p class="ag-empty" data-es="No se encontraron obras para «{{ $q }}»." data-en="No works found for «{{ $q }}».">No works found for «{{ $q }}».</p>
        @else
        <p class="ag-empty" data-es="Todavía no hay obras expuestas." data-en="No works on display yet.">No works on display yet.</p>
        @endif
        @endforelse
    </div>

    @if ($images->hasPages())
    <div class="ag-pagination">
        @if (! $images->onFirstPage())<a href="?page={{ $images->currentPage() - 1 }}@if ($q)&q={{ urlencode($q) }}@endif"><i class="fa-solid fa-arrow-left"></i></a>@endif
        <span>{{ $images->currentPage() }} / {{ $images->lastPage() }}</span>
        @if ($images->hasMorePages())<a href="?page={{ $images->currentPage() + 1 }}@if ($q)&q={{ urlencode($q) }}@endif"><i class="fa-solid fa-arrow-right"></i></a>@endif
    </div>
    @endif

</section>

<script>
    // Reordenar obras por arrastre (solo en Mi galería)
    (function () {
        const wall = document.querySelector('.ag-wall--reorder');
        if (!wall) return;
        const url = wall.dataset.reorderUrl;
        const csrf = wall.dataset.csrf;
        let dragEl = null;

        // Evita el arrastre nativo de imágenes/enlaces
        wall.querySelectorAll('img, .ag-frame').forEach(el => el.setAttribute('draggable', 'false'));

        wall.querySelectorAll('.ag-tool-move').forEach(function (handle) {
            const piece = handle.closest('.ag-piece');
            handle.addEventListener('dragstart', function (e) {
                dragEl = piece;
                piece.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                try { e.dataTransfer.setData('text/plain', piece.dataset.id); } catch (err) {}
                try { e.dataTransfer.setDragImage(piece, 30, 30); } catch (err) {}
            });
            handle.addEventListener('dragend', function () {
                if (!dragEl) return;
                dragEl.classList.remove('dragging');
                dragEl = null;
                saveOrder();
            });
        });

        wall.querySelectorAll('.ag-piece').forEach(function (piece) {
            piece.addEventListener('dragover', function (e) {
                if (!dragEl || piece === dragEl) return;
                e.preventDefault();
                const box = piece.getBoundingClientRect();
                const after = (e.clientY - box.top) / box.height > 0.5
                           || (e.clientX - box.left) / box.width > 0.5;
                if (after) piece.after(dragEl); else piece.before(dragEl);
            });
        });

        function saveOrder() {
            const ids = Array.from(wall.querySelectorAll('.ag-piece')).map(p => p.dataset.id);
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRFToken': csrf,
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'order=' + ids.join(',')
            }).catch(() => {});
        }
    })();
</script>
@endsection
