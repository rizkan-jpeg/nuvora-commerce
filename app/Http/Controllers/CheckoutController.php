<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\CheckoutRequest;
use App\Services\Cart;
use App\Services\CheckoutException;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function create(Request $request): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your bag is empty.']);
        }

        return view('shop.checkout', [
            'user' => $request->user(),
            'lines' => $this->cart->lines(),
            'summary' => $this->cart->summary(),
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkout): RedirectResponse
    {
        $data = $request->validated();

        try {
            $order = $checkout->placeOrder($request->user(), $this->cart, $data);
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->withErrors(['cart' => $e->getMessage()]);
        }

        if ($request->boolean('save_address')) {
            $request->user()->update([
                'phone' => $data['shipping_phone'],
                'address_line' => $data['shipping_address'],
                'city' => $data['shipping_city'],
                'postal_code' => $data['shipping_postal_code'],
            ]);
        }

        return redirect()->route('account.orders.show', $order)
            ->with('status', "Order {$order->number} placed. Complete the simulated payment below.");
    }
}
