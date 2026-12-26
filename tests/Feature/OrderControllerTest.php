<?php

use App\Models\Product;
use App\Models\User;

test('el carrito se conserva si falta un producto', function () {
    User::factory()->create();
    $product = Product::factory()->create([
        'is_available' => false,
    ]);

    $this->withSession(['cart' => [$product->id => 1]])
        ->from('/cart')
        ->post('/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
            'shipping_address' => [
                'street' => 'Calle Mayor, 4',
                'city' => 'Sevilla',
                'zip' => '41001',
            ],
        ])
        ->assertRedirect('/cart')
        ->assertSessionHasErrors('items')
        ->assertSessionHas('cart');
});
