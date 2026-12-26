<?php

namespace App\Actions\Orders;

use App\Enums\RefundStatus;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Order;
use App\Models\Refund;
use App\Services\PaymentGateway;
use Illuminate\Http\Client\RequestException;

class RefundOrderAction
{
    public function __construct(
        private PaymentGateway $payments,
    ) {}

    public function __invoke(Order $order): Refund
    {
        $refund = $this->startRefund($order);

        try {
            $gatewayId = $this->payments->refund(
                $order->id, $refund->amount,
            );
        } catch (RequestException $exception) {
            if ($exception->response->clientError()) {
                $refund->update(['status' => RefundStatus::Failed]);
            }

            throw $exception;
        }

        $refund->update([
            'status' => RefundStatus::Completed,
            'gateway_id' => $gatewayId,
        ]);

        return $refund;
    }

    private function startRefund(Order $order): Refund
    {
        if (! $order->canBeRefunded()) {
            throw new InvalidOrderStatusException(
                'Solo se puede devolver un pedido pagado.'
            );
        }

        $refund = $order->refund()->firstOrNew();

        if ($refund->exists
            && $refund->status !== RefundStatus::Failed) {
            throw new InvalidOrderStatusException(
                'La devolución ya está en proceso o completada.'
            );
        }

        $refund->fill([
            'amount' => $order->total,
            'status' => RefundStatus::Pending,
        ])->save();

        return $refund;
    }
}
