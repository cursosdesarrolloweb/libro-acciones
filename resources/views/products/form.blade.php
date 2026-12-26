@extends('layout')
@section('title', $product->exists ? 'Editar '.$product->name : 'Producto nuevo')
@section('content')
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @method($product->exists ? 'put' : 'post')
        <label>Nombre <input name="name" value="{{ old('name', $product->name) }}"></label>
        <label>Precio en céntimos <input name="price" value="{{ old('price', $product->price) }}"></label>
        @foreach ($categories as $category)
            <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked($product->categories->contains($category))> {{ $category->name }}</label>
        @endforeach
        <label>Imagen <input type="file" name="image"></label>
        <button>Guardar</button>
    </form>
@endsection
