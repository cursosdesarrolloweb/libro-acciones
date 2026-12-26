<?php

namespace App\Actions\Products;

use App\Models\Product;
use Illuminate\Http\UploadedFile;

class ProductPayload
{
    public function __construct(
        public Product $product,
        public array $data,
        public ?UploadedFile $image = null,
    ) {}
}
