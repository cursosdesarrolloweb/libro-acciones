<?php

namespace App\Http\Controllers;

use App\Actions\Invoices\GenerateInvoiceAction;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class InvoiceController extends Controller
{
    public function store(
        Order $order, GenerateInvoiceAction $generateInvoice,
    ): RedirectResponse {
        $invoice = $generateInvoice($order);

        return back()->with(
            'status', "Hemos generado la factura {$invoice->number}."
        );
    }
}
