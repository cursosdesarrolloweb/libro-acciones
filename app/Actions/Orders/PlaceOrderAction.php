<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Jobs\GenerateInvoice;
use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class PlaceOrderAction
{
    /**
     * @param  list<array{product_id: int, quantity: int}>  $items
     * @param  array{
     *     street: string, city: string, zip: string
     * }  $shippingAddress
     */
    public function __invoke(
        User $user, array $items, array $shippingAddress,
    ): Order {
        $products = Product::findOrFail(
            array_column($items, 'product_id')
        );

        $unavailable = $products->firstWhere('is_available', false);

        if ($unavailable) {
            throw new RuntimeException(
                "El producto {$unavailable->name} no está disponible."
            );
        }

        $order = $user->orders()->make([
            'total' => 0,
            'shipping_address' => $shippingAddress,
        ]);
        $order->changeStatus(OrderStatus::Pending);

        $total = 0;

        foreach ($items as $item) {
            $product = $products->find($item['product_id']);

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
            ]);

            $total += $product->price * $item['quantity'];
        }

        if ($total < 5000) {
            $total += 499;
        }

        $order->update(['total' => $total]);

        Mail::to($user)->send(new OrderPlacedMail($order));
        GenerateInvoice::dispatch($order);

        return $order;
    }
}
