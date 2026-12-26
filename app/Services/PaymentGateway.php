<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PaymentGateway
{
    public function refund(int $orderId, int $amount): string
    {
        return Http::baseUrl(config('services.payments.url'))
            ->withToken(config('services.payments.token'))
            ->post('/refunds', [
                'order_id' => $orderId,
                'amount' => $amount,
            ])
            ->throw()
            ->json('id');
    }
}
