<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function show(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect('/cart');
        }

        return view('checkout.show', [
            'items' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function process(CheckoutRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect('/cart');
        }

        $items = $this->cart->all();
        $total = $this->cart->total();

        $order = DB::transaction(function () use ($request, $items, $total) {
            $order = Order::create([
                ...$request->validated(),
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('checkout.success', $order)
            ->with('success', "Order #{$order->id} placed. Thank you!");
    }

    public function success(Order $order): View
    {
        $order->load('items');
        return view('checkout.success', compact('order'));
    }
}
