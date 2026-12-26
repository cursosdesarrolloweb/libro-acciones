<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Order;

class CancelOrderAction
{
    public function __invoke(Order $order): void
    {
        if (! $order->canBeCancelled()) {
            throw new InvalidOrderStatusException(
                'Este pedido ya no se puede cancelar.'
            );
        }

        $order->changeStatus(OrderStatus::Cancelled);
    }
}
