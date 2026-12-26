<?php

namespace App\Actions\Invoices;

use App\Models\Invoice;
use App\Models\Order;

class GenerateInvoiceAction
{
    public function __invoke(Order $order): Invoice
    {
        return Invoice::firstOrCreate(
            ['order_id' => $order->id],
            [
                'number' => sprintf('F-%06d', $order->id),
                'total' => $order->total,
            ],
        );
    }
}
