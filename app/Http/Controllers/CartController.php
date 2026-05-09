<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function view(): View
    {
        return view('cart', [
            'items' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $this->cart->add($product, $quantity);

        return back()->with('success', "Added {$product->name} to cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->cart->update($product->id, (int) $request->input('quantity', 1));
        return back()->with('success', 'Cart updated.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);
        return back()->with('success', 'Item removed.');
    }
}
