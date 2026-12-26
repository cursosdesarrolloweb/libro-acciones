<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class RetireProduct extends Command
{
    protected $signature = 'products:retire {product}';

    protected $description = 'Retira un producto de la tienda';

    public function handle(): int
    {
        $product = Product::findOrFail($this->argument('product'));
        $product->update(['is_available' => false]);

        $this->info("{$product->name}: producto retirado.");

        return self::SUCCESS;
    }
}
