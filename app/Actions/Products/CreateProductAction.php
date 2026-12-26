<?php

namespace App\Actions\Products;

use App\Actions\Products\Steps\SaveProduct;
use App\Actions\Products\Steps\StoreImage;
use App\Actions\Products\Steps\SyncCategories;
use App\Mail\ProductCreatedMail;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Pipeline;

class CreateProductAction
{
    public function __invoke(
        array $data, ?UploadedFile $image = null,
    ): Product {
        $product = new Product;

        DB::transaction(fn () => Pipeline::send(
            new ProductPayload($product, $data, $image)
        )->through([
            SaveProduct::class,
            StoreImage::class,
            SyncCategories::class,
        ])->thenReturn());

        Mail::to('almacen@example.com')
            ->send(new ProductCreatedMail($product));

        return $product;
    }
}
