@extends('layouts.app')
@push('extra_css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/miscellany/add.css') }}">
@endpush

@section('content')
<section class="add_event">
    <div>
        <form action="{{ route('products.add_product') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label data-es="Título del producto" data-en="Product title">Product title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
                <p>@error('title'){{ $message }}@enderror</p>
            </div>

            <div>
                <label data-es="Imagen" data-en="Image">Image</label>
                <input type="file" name="image" id="image" accept="image/*">
                <p>@error('image'){{ $message }}@enderror</p>
            </div>

            <div>
                <label data-es="Tamaño" data-en="Size">Size</label>
                <input type="text" name="size" value="{{ old('size') }}">
                <p>@error('size'){{ $message }}@enderror</p>
            </div>

            <div>
                <label data-es="Técnica" data-en="Technique">Technique</label>
                <input type="text" name="technique" value="{{ old('technique') }}">
                <p>@error('technique'){{ $message }}@enderror</p>
            </div>

            <div>
                <label data-es="Descripción" data-en="Description">Description</label>
                <textarea name="description">{{ old('description') }}</textarea>
                <p>@error('description'){{ $message }}@enderror</p>
            </div>

            <div>
                <button type="submit" data-es="Añadir producto" data-en="Add product">Add product</button>
            </div>
        </form>
    </div>
</section>
@endsection
