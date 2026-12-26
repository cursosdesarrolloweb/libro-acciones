<?php

namespace App\Actions\Products\Steps;

use App\Actions\Products\ProductPayload;
use Closure;
use Illuminate\Support\Arr;

class SaveProduct
{
    public function handle(
        ProductPayload $payload, Closure $next,
    ): mixed {
        $payload->product
            ->fill(Arr::only($payload->data, ['name', 'price']))
            ->save();

        return $next($payload);
    }
}
