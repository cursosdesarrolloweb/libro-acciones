<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use RuntimeException;

class CancelOrderAction
{
    public function __invoke(Order $order): void
    {
        if (! $order->canBeCancelled()) {
            throw new RuntimeException(
                'Este pedido ya no se puede cancelar.'
            );
        }

        $order->changeStatus(OrderStatus::Cancelled);
    }
}
