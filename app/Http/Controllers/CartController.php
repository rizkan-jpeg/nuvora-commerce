<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use App\Services\CheckoutException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index(): View
    {
        return view('shop.cart', [
            'lines' => $this->cart->lines(),
            'summary' => $this->cart->summary(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.config('shop.max_quantity_per_item')],
        ]);

        try {
            $this->cart->add($product, $data['quantity'] ?? 1);
        } catch (CheckoutException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return back()->with('status', "{$product->name} was added to your bag.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:'.config('shop.max_quantity_per_item')],
        ]);

        try {
            $this->cart->update($product, $data['quantity']);
        } catch (CheckoutException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        $line = collect($this->cart->raw())->get($product->id);
        $message = match (true) {
            $line === null => "{$product->name} was removed from your bag.",
            $line < $data['quantity'] => "Only {$line} of {$product->name} can be ordered right now.",
            default => 'Your bag was updated.',
        };

        return back()->with('status', $message);
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('status', "{$product->name} was removed from your bag.");
    }

    public function applyPromo(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:30']]);

        try {
            $promo = $this->cart->applyPromo($data['code']);
        } catch (CheckoutException $e) {
            return back()->withErrors(['code' => $e->getMessage()])->withInput();
        }

        return back()->with('status', "Promo {$promo->code} applied: {$promo->label()}.");
    }

    public function removePromo(): RedirectResponse
    {
        $this->cart->removePromo();

        return back()->with('status', 'Promo code removed.');
    }
}
