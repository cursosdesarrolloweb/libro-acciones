<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Mail\OrderShippedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class ShipOrderAction
{
    public function __invoke(
        Order $order, string $trackingNumber,
    ): void {
        if (! $order->canBeShipped()) {
            throw new RuntimeException(
                'Solo se puede enviar un pedido pagado.'
            );
        }

        $order->fill([
            'tracking_number' => $trackingNumber,
            'shipped_at' => now(),
        ]);
        $order->changeStatus(OrderStatus::Shipped);

        Mail::to($order->user)
            ->queue(new OrderShippedMail($order));
    }
}
