<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Jobs\GenerateInvoice;
use App\Mail\OrderPlacedMail;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')
                    ->where('is_available', true),
            ],
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'shipping_address.street' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.zip' => 'required|string|max:10',
        ]);

        $customer = $request->user();

        $order = $customer->orders()->make([
            'total' => 0,
            'shipping_address' => $data['shipping_address'],
        ]);
        $order->changeStatus(OrderStatus::Pending);

        $amount = 0;

        foreach ($data['items'] as $line) {
            $product = Product::findOrFail($line['product_id']);
            $amount += $line['quantity'] * $product->price;

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $line['quantity'],
                'unit_price' => $product->price,
            ]);
        }

        $order->update(['total' => $amount]);

        Mail::to($customer)->send(new OrderPlacedMail($order));
        GenerateInvoice::dispatch($order);

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'total' => $order->total,
        ], 201);
    }
}
