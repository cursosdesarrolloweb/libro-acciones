<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Services\PaymentGateway;

class RefundOrderAction
{
    public function __construct(
        private PaymentGateway $payments,
    ) {}

    public function __invoke(Order $order): string
    {
        return $this->payments->refund($order->id, $order->total);
    }
}
