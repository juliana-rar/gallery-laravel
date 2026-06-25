@extends('layouts.app')
@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/miscellany/add.css') }}">
@endpush

@section('content')
<section class="add_event">
    <div>
        <form action="{{ route('miscellany.add_miscellany') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label data-es="Título del evento" data-en="Event title">Event title</label>
                <input type="text" name="title" required>
                <input type="text" name="title_en">
                <p>@error('title')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label data-es="Categoría" data-en="Category">Category</label>
                <select name="category_id" id="category">
                    @foreach ($event_categories as $category)
                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                    @endforeach
                </select>
                <p>@error('category_id')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label data-es="Descripción" data-en="Description">Description</label>
                <textarea name="description"></textarea>
                <label data-es="Descripción (inglés)" data-en="Description (English)">Description (English)</label>
                <textarea name="description_en"></textarea>
                <p>@error('description')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label data-es="Imagen" data-en="Image">Image</label>
                <input type="file" name="image" id="image" accept="image/*">
                <p>@error('image')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label><span data-es="Vídeo" data-en="Video">Video</span> <small data-es="(opcional, .mp4)" data-en="(optional, .mp4)">(optional, .mp4)</small></label>
                <input type="file" name="video" id="video" accept="video/mp4">
                <p>@error('video')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <button type="submit" data-es="Añadir pieza" data-en="Add piece">Add piece</button>
            </div>
        </form>
    </div>
</section>
@endsection
