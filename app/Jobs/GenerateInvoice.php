<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateInvoice implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Invoice::create([
            'order_id' => $this->order->id,
            'number' => sprintf('F-%06d', $this->order->id),
            'total' => $this->order->total,
        ]);
    }
}
