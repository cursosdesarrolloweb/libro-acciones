<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Jobs\GenerateInvoice;
use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class PlaceOrderAction
{
    public function __invoke(User $user, array $data): Order
    {
        $products = Product::findOrFail(
            array_column($data['items'], 'product_id')
        );

        $order = $user->orders()->make([
            'total' => 0,
            'shipping_address' => $data['shipping_address'],
        ]);
        $order->changeStatus(OrderStatus::Pending);

        $total = 0;

        foreach ($data['items'] as $item) {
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
