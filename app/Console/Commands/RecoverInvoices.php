<?php

namespace App\Console\Commands;

use App\Actions\Invoices\GenerateInvoiceAction;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Command;

class RecoverInvoices extends Command
{
    protected $signature = 'invoices:recover';

    protected $description = 'Genera las facturas de los pedidos que no la tienen';

    public function handle(
        GenerateInvoiceAction $generateInvoice,
    ): int {
        $orders = Order::doesntHave('invoice')
            ->where('status', '!=', OrderStatus::Cancelled)
            ->get();

        foreach ($orders as $order) {
            $invoice = $generateInvoice($order);

            $this->info("Pedido {$order->id}: {$invoice->number}");
        }

        return self::SUCCESS;
    }
}
