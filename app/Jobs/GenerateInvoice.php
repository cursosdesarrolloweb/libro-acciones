<?php

namespace App\Jobs;

use App\Actions\Invoices\GenerateInvoiceAction;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateInvoice implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function handle(
        GenerateInvoiceAction $generateInvoice,
    ): void {
        $generateInvoice($this->order);
    }
}
