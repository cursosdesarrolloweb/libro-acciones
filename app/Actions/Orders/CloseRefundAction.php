<?php

namespace App\Actions\Orders;

use App\Enums\RefundStatus;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Refund;

class CloseRefundAction
{
    public function __invoke(
        Refund $refund, RefundStatus $status,
    ): void {
        if ($refund->status !== RefundStatus::Pending) {
            throw new InvalidOrderStatusException(
                'Esta devolución no está en proceso.'
            );
        }

        $refund->update(['status' => $status]);
    }
}
