<?php

use App\Actions\Orders\RefundOrderAction;
use App\Enums\OrderStatus;
use App\Enums\RefundStatus;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

beforeEach(fn () => Http::preventStrayRequests());

test('no se puede devolver un pedido sin pagar', function () {
    Http::fake();
    $order = Order::factory()->create([
        'status' => OrderStatus::Pending,
    ]);

    expect(fn () => app(RefundOrderAction::class)($order))
        ->toThrow(InvalidOrderStatusException::class);

    Http::assertNothingSent();
});

test('devuelve el importe de un pedido pagado', function () {
    Http::fake(['*/refunds' => Http::response(['id' => 're_1'])]);
    $order = Order::factory()->create();

    $refund = app(RefundOrderAction::class)($order);

    expect($refund->status)->toBe(RefundStatus::Completed)
        ->and($refund->gateway_id)->toBe('re_1');

    Http::assertSent(
        fn (Request $request) => $request['amount'] === 4999
    );
});

test('guarda el estado si la API falla', function (
    int $code, RefundStatus $status,
) {
    Http::fake(['*/refunds' => Http::response([], $code)]);
    $order = Order::factory()->create();

    expect(fn () => app(RefundOrderAction::class)($order))
        ->toThrow(RequestException::class);

    expect($order->refund->status)->toBe($status);
})->with([
    'rechaza la petición' => [422, RefundStatus::Failed],
    'tiene un error' => [503, RefundStatus::Pending],
]);

test('sin respuesta, no se puede repetir', function () {
    Http::fake(['*/refunds' => Http::failedConnection()]);
    $order = Order::factory()->create();
    $refundOrder = app(RefundOrderAction::class);

    expect(fn () => $refundOrder($order))
        ->toThrow(ConnectionException::class);
    expect(fn () => $refundOrder($order))
        ->toThrow(InvalidOrderStatusException::class);

    expect($order->refund->status)->toBe(RefundStatus::Pending);
    Http::assertSentCount(1);
});
