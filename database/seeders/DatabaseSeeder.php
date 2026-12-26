<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([1, 2, 3] as $number) {
            User::factory()->create(['name' => "Cliente {$number}", 'email' => "cliente{$number}@example.com"]);
        }

        Category::create(['name' => 'Ropa']);
        Category::create(['name' => 'Hogar']);

        Product::create(['name' => 'Camiseta azul', 'price' => 1999]);
        Product::create(['name' => 'Taza', 'price' => 950]);
        Product::create(['name' => 'Sudadera', 'price' => 4500]);
        Product::create(['name' => 'Gorra', 'price' => 1500, 'is_available' => false]);

        foreach ([1 => 1, 2 => 2, 3 => 1, 4 => 1] as $productId => $categoryId) {
            Product::findOrFail($productId)->categories()->attach($categoryId);
        }

        // cliente, estado, producto, cantidad, días desde el último cambio, seguimiento, con factura
        $orders = [
            [1, 'paid', 3, 2, 1, null, true],
            [1, 'pending', 1, 1, 2, null, true],
            [1, 'shipped', 2, 2, 6, 'ES-1003', true],
            [2, 'paid', 1, 3, 1, null, false],
            [3, 'cancelled', 4, 1, 9, null, true],
        ];

        foreach ($orders as $order) {
            $this->order(...$order);
        }
    }

    private function order(int $userId, string $status, int $productId, int $quantity, int $days, ?string $trackingNumber, bool $withInvoice): void
    {
        $date = now()->subDays($days);
        $product = Product::findOrFail($productId);
        $subtotal = $product->price * $quantity;
        $total = $subtotal < 5000 ? $subtotal + 499 : $subtotal;

        $order = User::findOrFail($userId)->orders()->forceCreate([
            'status' => $status,
            'total' => $total,
            'shipping_address' => ['street' => 'Calle Mayor, 1', 'city' => 'Cádiz', 'zip' => '11001'],
            'tracking_number' => $trackingNumber,
            'status_changed_at' => $date,
            'shipped_at' => $trackingNumber ? $date : null,
            'created_at' => $date,
            'updated_at' => $date,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'unit_price' => $product->price,
        ]);

        if ($withInvoice) {
            $order->invoice()->create(['number' => sprintf('F-%06d', $order->id), 'total' => $total]);
        }
    }
}
