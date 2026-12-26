<?php

namespace App\Actions\Products\Steps;

use App\Actions\Products\ProductPayload;
use Closure;

class SyncCategories
{
    public function handle(
        ProductPayload $payload, Closure $next,
    ): mixed {
        $payload->product->categories()
            ->sync($payload->data['categories'] ?? []);

        return $next($payload);
    }
}
