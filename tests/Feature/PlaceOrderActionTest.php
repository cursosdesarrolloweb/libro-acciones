<?php

use App\Events\OrderPlaced;
use App\Exceptions\ProductNotAvailableException;
use App\Jobs\GenerateInvoice;
use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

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

test('avisa al cliente y genera la factura', function () {
    Mail::fake();
    Queue::fake();
    Event::fake([OrderPlaced::class]);
    $product = Product::factory()->create();

    $order = placeOrder([
        ['product_id' => $product->id, 'quantity' => 1],
    ]);

    Mail::assertQueued(
        fn (OrderPlacedMail $mail) => $mail->hasTo(
            $order->user->email
        )
    );
    Queue::assertPushed(
        fn (GenerateInvoice $job) => $job->order->is($order)
    );
    Event::assertDispatched(OrderPlaced::class);
});

test('si la importación falla, no se envía nada', function () {
    Event::fake([JobProcessing::class]);
    $product = Product::factory()->create();

    expect(fn () => DB::transaction(function () use ($product) {
        placeOrder([
            ['product_id' => $product->id, 'quantity' => 1],
        ]);

        throw new RuntimeException('Falla la fila siguiente');
    }))->toThrow('Falla la fila siguiente');

    Event::assertNotDispatched(JobProcessing::class);
});

test('los envíos esperan a la transacción', function () {
    Event::fake([JobProcessing::class]);
    $product = Product::factory()->create();

    DB::transaction(function () use ($product) {
        placeOrder([
            ['product_id' => $product->id, 'quantity' => 1],
        ]);

        Event::assertNotDispatched(JobProcessing::class);
    });

    Event::assertDispatched(JobProcessing::class, 3);
});
