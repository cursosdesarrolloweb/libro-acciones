<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CancelOrderAction;
use App\Actions\Orders\PlaceOrderAction;
use App\Enums\OrderStatus;
use App\Http\Requests\ShipOrderRequest;
use App\Mail\OrderShippedMail;
use App\Models\Order;
use App\Services\PaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', ['orders' => Order::latest('id')->get()]);
    }

    public function show(Order $order): View
    {
        return view('orders.show', ['order' => $order]);
    }

    public function store(
        Request $request, PlaceOrderAction $placeOrder,
    ): RedirectResponse {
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

        $order = $placeOrder($request->user(), $data);

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('status', 'Hemos recibido tu pedido.');
    }

    public function cancel(
        Order $order, CancelOrderAction $cancelOrder,
    ): RedirectResponse {
        abort_unless($order->canBeCancelled(), 403);

        $cancelOrder($order);

        return back()->with('status', 'Hemos cancelado el pedido.');
    }

    public function ship(ShipOrderRequest $request, Order $order): RedirectResponse
    {
        $order->fill([
            'tracking_number' => $request->validated('tracking_number'),
            'shipped_at' => now(),
        ]);
        $order->changeStatus(OrderStatus::Shipped);

        Mail::to($order->user)->queue(new OrderShippedMail($order));

        return back()->with('status', 'Hemos enviado el pedido.');
    }

    public function refund(Order $order, PaymentGateway $payments): RedirectResponse
    {
        $refundId = $payments->refund($order->id, $order->total);

        return back()->with('status', "Hemos devuelto el importe. Devolución {$refundId}.");
    }
}
