<?php

namespace App\Http\Controllers\Api;

use App\Actions\Orders\PlaceOrderAction;
use App\Exceptions\ProductNotAvailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function store(
        StoreOrderRequest $request, PlaceOrderAction $placeOrder,
    ): JsonResponse {
        try {
            $order = $placeOrder(
                $request->user(),
                $request->validated('items'),
                $request->validated('shipping_address'),
            );
        } catch (ProductNotAvailableException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'product_id' => $exception->product->id,
            ], 409);
        }

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'total' => $order->total,
        ], 201);
    }
}
