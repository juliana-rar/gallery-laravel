@extends('layouts.app')

@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/gallery/gallery.css') }}">
@endpush

@section('content')
<section class="artwork">
    <a class="aw-back" href="{{ route('gallery.gallery_list') }}"><i class="fa-solid fa-arrow-left"></i> {{ $site_settings->nav_gallery ?: 'Galería' }}</a>

    <div class="aw-stage">
        <div class="aw-frame">
            <img src="{{ $image->image_url }}" alt="{{ $image->title }}">
        </div>

        <aside class="aw-info">
            @if (auth()->check() && $image->user_id == auth()->id())
            <div class="aw-owner">
                <a href="{{ route('gallery.edit_image', $image->id) }}"><i class="fa-solid fa-pen"></i> <span data-es="Editar" data-en="Edit">Edit</span></a>
                <a class="aw-owner-del" href="{{ route('gallery.delete_image', $image->id) }}"
                   onclick="return confirm('¿Eliminar «{{ $image->title }}»?');"><i class="fa-solid fa-trash"></i> <span data-es="Eliminar" data-en="Delete">Delete</span></a>
            </div>
            @endif
            @if ($image->is_premium)<span class="aw-premium"><i class="fa-solid fa-crown"></i> Premium</span>@endif
            @if ($image->category)
            <a class="aw-collection" href="{{ route('gallery.category_gallery', $image->category->slug) }}" data-es="{{ $image->category->title }}" data-en="{{ $image->category->title_en ?: $image->category->title }}">{{ $image->category->title_en ?: $image->category->title }}</a>
            @endif
            <h1 data-es="{{ $image->title }}" data-en="{{ $image->title_en ?: $image->title }}">{{ $image->title_en ?: $image->title }}</h1>
            <p class="aw-artist">{{ $image->user->full_name ?: $image->user->username }}@if ($image->year), {{ $image->year }}@endif</p>

            @if ($image->description)
            <p class="aw-desc"><span class="lang-es">{{ $image->description }}</span><span class="lang-en">@if ($image->description_en){{ $image->description_en }}@else{{ $image->description }}@endif</span></p>
            @endif

            <dl class="aw-specs">
                @if ($image->technique)<dt data-es="Técnica" data-en="Technique">Technique</dt><dd data-es="{{ $image->technique }}" data-en="{{ $image->technique_en ?: $image->technique }}">{{ $image->technique_en ?: $image->technique }}</dd>@endif
                @if ($image->paper_size)<dt data-es="Tamaño de papel" data-en="Paper size">Paper size</dt><dd data-es="{{ $image->paper_size }}" data-en="{{ $image->paper_size_en ?: $image->paper_size }}">{{ $image->paper_size_en ?: $image->paper_size }}</dd>@endif
                @if ($image->dimensions)<dt data-es="Dimensiones" data-en="Dimensions">Dimensions</dt><dd data-es="{{ $image->dimensions }}" data-en="{{ $image->dimensions_en ?: $image->dimensions }}">{{ $image->dimensions_en ?: $image->dimensions }}</dd>@endif
                @if ($image->year)<dt data-es="Año" data-en="Year">Year</dt><dd>{{ $image->year }}</dd>@endif
            </dl>

            <div class="aw-status">
                @if ($image->available)
                <span class="aw-avail"><i class="fa-solid fa-circle"></i> <span data-es="Disponible" data-en="Available">Available</span></span>
                @else
                <span class="aw-sold"><i class="fa-solid fa-circle"></i> <span data-es="Vendido" data-en="Sold">Sold</span></span>
                @endif
                @if ($image->price)<span class="aw-price">{{ $image->price }} €</span>@endif
            </div>

            @if ($image->available)
            <a class="aw-enquire" href="mailto:?subject=Consulta sobre la obra «{{ $image->title }}»">
                <i class="fa-solid fa-envelope"></i> <span data-es="Consultar disponibilidad" data-en="Enquire about availability">Enquire about availability</span>
            </a>
            @endif
        </aside>
    </div>

    @if ($related && count($related))
    <div class="aw-related">
        <h2 data-es="Más de esta colección" data-en="More from this collection">More from this collection</h2>
        <div class="aw-related-grid">
            @foreach ($related as $r)
            <a href="{{ route('gallery.image_details', $r->slug) }}">
                <img src="{{ $r->image_url }}" alt="{{ $r->title }}" loading="lazy">
                <span data-es="{{ $r->title }}" data-en="{{ $r->title_en ?: $r->title }}">{{ $r->title_en ?: $r->title }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</section>
@endsection
