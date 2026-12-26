<?php

namespace App\Actions\Products;

use App\Actions\Products\Steps\SaveProduct;
use App\Actions\Products\Steps\StoreImage;
use App\Actions\Products\Steps\SyncCategories;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Pipeline;

class UpdateProductAction
{
    public function __invoke(
        Product $product, array $data, ?UploadedFile $image = null,
    ): void {
        DB::transaction(fn () => Pipeline::send(
            new ProductPayload($product, $data, $image)
        )->through([
            SaveProduct::class,
            StoreImage::class,
            SyncCategories::class,
        ])->thenReturn());
    }
}
