<?php

use App\Actions\Orders\PlaceOrderAction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function placeOrder(array $items): Order
{
    return app(PlaceOrderAction::class)(
        User::factory()->create(),
        $items,
        [
            'street' => 'Calle Mayor, 4',
            'city' => 'Sevilla',
            'zip' => '41001',
        ],
    );
}
