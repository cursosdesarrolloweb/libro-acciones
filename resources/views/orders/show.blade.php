@use('App\Enums\OrderStatus')
@use('App\Support\Money')
@extends('layout')
@section('title', 'Pedido '.$order->id)
@section('content')
    <p>Estado: <span class="{{ $order->status->color() }}">{{ $order->status->label() }}</span></p>
    <table>
        <tr><th>Producto</th><th>Cantidad</th><th>Precio</th></tr>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ Money::format($item->unit_price) }}</td>
            </tr>
        @endforeach
    </table>
    <p>Total: {{ Money::format($order->total) }}</p>
    <p>Dirección: {{ implode(', ', $order->shipping_address) }}</p>
    <p>Factura: {{ $order->invoice?->number ?? 'sin generar' }}</p>
    @if (! $order->invoice)
        <form method="post"
            action="{{ route('invoices.store', $order) }}">
            @csrf
            <button>Generar la factura</button>
        </form>
    @endif
    @if ($order->refund)
        <p>Devolución: {{ $order->refund->status->label() }}</p>
    @endif
    @if ($order->tracking_number)
        <p>Seguimiento: {{ $order->tracking_number }}</p>
    @endif

    <form method="post" action="{{ route('orders.repeat', $order) }}">
        @csrf
        <button>Repetir pedido</button>
    </form>

    @if ($order->canBeCancelled())
        <form method="post" action="{{ route('orders.cancel', $order) }}">
            @csrf
            <button>Cancelar pedido</button>
        </form>
    @endif

    @if ($order->canBeShipped())
        <form method="post" action="{{ route('orders.ship', $order) }}">
            @csrf
            <input name="tracking_number" placeholder="Número de seguimiento" required>
            <button>Enviar pedido</button>
        </form>
    @endif

    @if (in_array($order->status, [OrderStatus::Paid, OrderStatus::Shipped]))
        <form method="post" action="{{ route('orders.refund', $order) }}">
            @csrf
            <button>Devolver el importe</button>
        </form>
    @endif
@endsection
