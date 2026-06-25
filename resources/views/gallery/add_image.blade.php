@extends('layouts.app')

@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/gallery/add_image.css') }}">
@endpush

@section('content')
<section class="gallery-form">
    <div class="gf-card">
        <p class="gf-eyebrow" data-es="Nueva pieza" data-en="New piece">New piece</p>
        <h1><span data-es="Añadir obra a" data-en="Add work to">Add work to</span> {{ $site_settings->nav_gallery ?: 'Galería' }}</h1>

        <form action="{{ route('gallery.add_image') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="gf-field">
                <label><i class="fa-solid fa-image"></i> <span data-es="Imagen de la obra" data-en="Artwork image">Artwork image</span></label>
                <label class="gf-drop" id="gfDrop">
                    <input type="file" name="image" id="gfFile" accept="image/*" required hidden>
                    <img id="gfPreview" alt="">
                    <span id="gfPlaceholder"><i class="fa-solid fa-cloud-arrow-up"></i> <span data-es="Haz clic o arrastra una imagen aquí" data-en="Click or drag an image here">Click or drag an image here</span></span>
                </label>
                @error('image') <p class="gf-err">{{ $message }}</p> @enderror
            </div>

            <div class="gf-field">
                <label><i class="fa-solid fa-heading"></i> <span data-es="Título de la obra" data-en="Artwork title">Artwork title</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required>
                <input type="text" name="title_en" value="{{ old('title_en') }}" placeholder="English (optional)">
                @error('title') <p class="gf-err">{{ $message }}</p> @enderror
            </div>

            <div class="gf-field">
                <label><i class="fa-solid fa-layer-group"></i> <span data-es="Colección" data-en="Collection">Collection</span></label>
                <select name="category_id">
                    <option value="" data-es="— Sin colección —" data-en="— No collection —">— No collection —</option>
                    @foreach ($gallery_categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->title }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="gf-err">{{ $message }}</p> @enderror
            </div>

            <div class="gf-row">
                <div class="gf-field">
                    <label><i class="fa-solid fa-brush"></i> <span data-es="Técnica" data-en="Technique">Technique</span></label>
                    <input type="text" name="technique" placeholder="Oil on canvas" data-es="Óleo sobre lienzo" data-en="Oil on canvas" value="{{ old('technique') }}">
                    <input type="text" name="technique_en" value="{{ old('technique_en') }}" placeholder="English (optional)">
                </div>
                <div class="gf-field">
                    <label><i class="fa-solid fa-file"></i> <span data-es="Tamaño de papel" data-en="Paper size">Paper size</span></label>
                    <input type="text" name="paper_size" placeholder="A3 (29,7 × 42 cm)" value="{{ old('paper_size') }}">
                    <input type="text" name="paper_size_en" value="{{ old('paper_size_en') }}" placeholder="English (optional)">
                </div>
            </div>

            <div class="gf-row">
                <div class="gf-field">
                    <label><i class="fa-solid fa-ruler-combined"></i> <span data-es="Dimensiones" data-en="Dimensions">Dimensions</span></label>
                    <input type="text" name="dimensions" placeholder="100 × 80 cm" value="{{ old('dimensions') }}">
                    <input type="text" name="dimensions_en" value="{{ old('dimensions_en') }}" placeholder="English (optional)">
                </div>
                <div class="gf-field">
                    <label><i class="fa-solid fa-calendar"></i> <span data-es="Año" data-en="Year">Year</span></label>
                    <input type="text" name="year" placeholder="2026" value="{{ old('year') }}">
                </div>
            </div>

            <div class="gf-field">
                <label><i class="fa-solid fa-euro-sign"></i> <span data-es="Precio (opcional)" data-en="Price (optional)">Price (optional)</span></label>
                <input type="number" step="0.01" name="price" placeholder="0.00" value="{{ old('price') }}">
            </div>

            <div class="gf-field gf-check">
                <label class="gf-switch">
                    <input type="checkbox" name="available" value="1" checked>
                    <span></span> <span data-es="Disponible para venta" data-en="Available for sale">Available for sale</span>
                </label>
            </div>

            <div class="gf-field gf-check">
                <label class="gf-switch">
                    <input type="checkbox" name="is_premium" value="1">
                    <span></span> <i class="fa-solid fa-crown"></i> <span data-es="Obra premium" data-en="Premium artwork">Premium artwork</span>
                </label>
            </div>

            <div class="gf-field">
                <label><i class="fa-solid fa-align-left"></i> <span data-es="Descripción" data-en="Description">Description</span></label>
                <textarea name="description" rows="3" placeholder="Inspiration, context, series…" data-es="Inspiración, contexto, serie…" data-en="Inspiration, context, series…">{{ old('description') }}</textarea>
                <textarea name="description_en" rows="3" placeholder="Description (English, optional)">{{ old('description_en') }}</textarea>
                @error('description') <p class="gf-err">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="gf-submit"><i class="fa-solid fa-paint-roller"></i> <span data-es="Publicar obra" data-en="Publish artwork">Publish artwork</span></button>
        </form>
    </div>
</section>

<script>
    const file = document.getElementById('gfFile');
    const preview = document.getElementById('gfPreview');
    const placeholder = document.getElementById('gfPlaceholder');
    const drop = document.getElementById('gfDrop');

    file.addEventListener('change', () => {
        const f = file.files[0];
        if (!f) return;
        preview.src = URL.createObjectURL(f);
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        drop.classList.add('has-image');
    });
    ['dragover', 'dragenter'].forEach(ev =>
        drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('dragging'); }));
    ['dragleave', 'drop'].forEach(ev =>
        drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('dragging'); }));
    drop.addEventListener('drop', e => {
        if (e.dataTransfer.files.length) {
            file.files = e.dataTransfer.files;
            file.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
