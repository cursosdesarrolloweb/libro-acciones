@extends('layout')
@section('title', 'Aplicación móvil')
@section('content')
    <p>Esta página hace la misma petición que la aplicación móvil: compra 1 camiseta azul con la API.</p>
    <button id="buy">Comprar la camiseta</button>
    <pre id="response"></pre>

    <script>
        document.getElementById('buy').addEventListener('click', async () => {
            const response = await fetch('{{ route('api.orders.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({
                    items: [{ product_id: 1, quantity: 1 }],
                    shipping_address: { street: 'Calle Mayor, 1', city: 'Cádiz', zip: '11001' },
                }),
            });

            document.getElementById('response').textContent =
                `Código ${response.status}\n${JSON.stringify(await response.json(), null, 4)}`;
        });
    </script>
@endsection
