<?php

namespace App\Support;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

/** Responde en lugar de la API de pagos. Rechaza el pedido 3 y no responde con el pedido 4. */
class FakePayments
{
    public static function register(): void
    {
        Http::fake([
            config('services.payments.url').'/*' => fn (Request $request) => match ($request['order_id']) {
                3 => Http::response(['error' => 'La devolución está fuera de plazo.'], 422),
                4 => Http::failedConnection('La API de pagos no responde.')($request),
                default => Http::response(['id' => 're_'.random_int(1000, 9999)]),
            },
        ]);
    }
}
