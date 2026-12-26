<?php

use App\Exceptions\ProductNotAvailableException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

test('el total incluye las líneas y el envío', function () {
    $shirt = Product::factory()->create(['price' => 1999]);
    $mug = Product::factory()->create(['price' => 950]);

    $order = placeOrder([
        ['product_id' => $shirt->id, 'quantity' => 1],
        ['product_id' => $mug->id, 'quantity' => 2],
    ]);

    expect($order->total)->toBe(4398)
        ->and($order->items)->toHaveCount(2);
});

test('el envío es gratis a partir de 50 €', function () {
    $product = Product::factory()->create(['price' => 5000]);

    $order = placeOrder([
        ['product_id' => $product->id, 'quantity' => 1],
    ]);

    expect($order->total)->toBe(5000);
});

test('no se puede comprar un producto retirado', function () {
    $product = Product::factory()->create([
        'is_available' => false,
    ]);

    expect(fn () => placeOrder([
        ['product_id' => $product->id, 'quantity' => 1],
    ]))->toThrow(ProductNotAvailableException::class);

    expect(Order::count())->toBe(0);
});

test('si falla una línea, no se guarda el pedido', function () {
    [$shirt, $mug] = Product::factory()->count(2)->create();

    OrderItem::creating(function (OrderItem $item) use ($mug) {
        if ($item->product_id === $mug->id) {
            throw new RuntimeException('Falla la segunda línea');
        }
    });

    expect(fn () => placeOrder([
        ['product_id' => $shirt->id, 'quantity' => 1],
        ['product_id' => $mug->id, 'quantity' => 1],
    ]))->toThrow('Falla la segunda línea');

    expect(Order::count())->toBe(0)
        ->and(OrderItem::count())->toBe(0);
});
