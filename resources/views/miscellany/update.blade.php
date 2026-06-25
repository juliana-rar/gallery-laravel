@extends('layouts.app')
@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/miscellany/add.css') }}">
@endpush
@section('content')

<section class="add_event">
    <div>
        <form action="{{ route('miscellany.update_miscellany', $event->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="title" data-es="Título" data-en="Title">Title</label>
                <input type="text" name="title" value="{{ optional($event)->title }}" required>
                <input type="text" name="title_en" value="{{ optional($event)->title_en }}" placeholder="English (optional)">
                <p>@error('title')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label for="category" data-es="Categoría" data-en="Category">Category</label>
                <select name="category_id" id="category_id">
                    @foreach ($event_categories as $category)
                    <option value="{{ $category->id }}" @selected(optional($event)->category_id == $category->id)>
                        {{ $category->title }}
                    </option>
                    @endforeach
                </select>
                <p>@error('category_id')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label for="description" data-es="Descripción" data-en="Description">Description</label>
                <textarea name="description">{{ optional($event)->description }}</textarea>
                <label data-es="Descripción (inglés)" data-en="Description (English)">Description (English)</label>
                <textarea name="description_en">{{ optional($event)->description_en }}</textarea>
                <p>@error('description')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <!-- CAMPO DE IMAGEN SIN PREVISUALIZACIÓN -->
            <div>
                <label for="image" data-es="Imagen" data-en="Image">Image</label>
                <input type="file" name="image" accept="image/*">
                @if ($event->image)<small><span data-es="Actual:" data-en="Current:">Current:</span> <a href="{{ $event->image_url }}" target="_blank">{{ $event->image }}</a></small>@endif
                <p>@error('image')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <label for="video"><span data-es="Vídeo" data-en="Video">Video</span> <small data-es="(opcional, .mp4)" data-en="(optional, .mp4)">(optional, .mp4)</small></label>
                <input type="file" name="video" accept="video/mp4">
                @if ($event->video)<small><span data-es="Actual:" data-en="Current:">Current:</span> <a href="{{ $event->video_url }}" target="_blank">{{ $event->video }}</a></small>@endif
                <p>@error('video')<small class="text-danger">{{ $message }}</small>@enderror</p>
            </div>

            <div>
                <button type="submit" data-es="Actualizar" data-en="Update">Update</button>
            </div>
        </form>
    </div>
</section>
@endsection
