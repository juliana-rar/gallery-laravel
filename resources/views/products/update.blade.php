@extends('layouts.app')
@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/miscellany/add.css') }}">
@endpush
@section('content')

<section class="add_event">
    <div>
        <form action="{{ route('products.update_product', $product->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="title" data-es="Título" data-en="Title">Title</label>
                <input type="text" name="title" value="{{ $product->title }}">
                <input type="text" name="title_en" value="{{ $product->title_en }}" placeholder="English (optional)">
                <p>@error('title'){{ $message }}@enderror</p>
            </div>

            <div>
                <label for="size" data-es="Tamaño" data-en="Size">Size</label>
                <input type="text" name="size" value="{{ $product->size }}">
                <p>@error('size'){{ $message }}@enderror</p>
            </div>

            <div>
                <label for="technique" data-es="Técnica" data-en="Technique">Technique</label>
                <input type="text" name="technique" value="{{ $product->technique }}">
                <p>@error('technique'){{ $message }}@enderror</p>
            </div>

            <div>
                <label for="description" data-es="Descripción" data-en="Description">Description</label>
                <textarea name="description">{{ $product->description }}</textarea>
                <label data-es="Descripción (inglés)" data-en="Description (English)">Description (English)</label>
                <textarea name="description_en">{{ $product->description_en }}</textarea>
                <p>@error('description'){{ $message }}@enderror</p>
            </div>

            <div>
                <label for="image" data-es="Imagen" data-en="Image">Image</label>
                <input type="file" name="image" accept="image/*">
                @if ($product->image)<small><span data-es="Actual:" data-en="Current:">Current:</span> <a href="{{ $product->image_url }}" target="_blank">{{ $product->image }}</a></small>@endif
                <p>@error('image'){{ $message }}@enderror</p>
            </div>

            <div>
                <button type="submit" data-es="Actualizar" data-en="Update">Update</button>
            </div>
        </form>
    </div>
</section>
@endsection
