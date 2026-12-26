<?php

namespace App\Actions\Products\Steps;

use App\Actions\Products\ProductPayload;
use App\Services\ImageStorage;
use Closure;

class StoreImage
{
    public function __construct(
        private ImageStorage $images,
    ) {}

    public function handle(
        ProductPayload $payload, Closure $next,
    ): mixed {
        if ($payload->image) {
            $this->images->delete($payload->product->image);

            $payload->product->update([
                'image' => $this->images->store(
                    $payload->image, 'products'
                ),
            ]);
        }

        return $next($payload);
    }
}
