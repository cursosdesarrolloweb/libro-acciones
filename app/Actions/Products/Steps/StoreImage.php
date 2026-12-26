<?php

namespace App\Actions\Products\Steps;

use App\Actions\Products\ProductPayload;
use App\Services\ImageStorage;
use Closure;
use Illuminate\Support\Facades\DB;
use Throwable;

class StoreImage
{
    public function __construct(
        private ImageStorage $images,
    ) {}

    public function handle(
        ProductPayload $payload, Closure $next,
    ): mixed {
        if (! $payload->image) {
            return $next($payload);
        }

        $oldPath = $payload->product->image;
        $path = $this->images->store($payload->image, 'products');

        try {
            $payload->product->update(['image' => $path]);
            $result = $next($payload);
        } catch (Throwable $exception) {
            $this->images->delete($path);

            throw $exception;
        }

        DB::afterCommit(fn () => $this->images->delete($oldPath));

        return $result;
    }
}
