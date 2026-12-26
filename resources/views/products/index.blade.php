@use('App\Support\Money')
@extends('layout')
@section('title', 'Productos')
@section('content')
    <table>
        <tr><th>Producto</th><th>Precio</th><th></th></tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ Money::format($product->price) }}</td>
                <td>
                    <form method="post" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <button>Añadir al carrito</button>
                    </form>
                    <a href="{{ route('products.edit', $product) }}">Editar</a>
                </td>
            </tr>
        @endforeach
    </table>
    <p><a href="{{ route('products.create') }}">Producto nuevo</a></p>
@endsection
