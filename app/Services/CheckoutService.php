<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private InventoryService $inventory) {}

    /**
     * Turn the cart into an order. Everything happens in one transaction:
     * prices are re-read, stock is locked and decremented, the promo usage is
     * counted, and the cart is cleared only after the commit succeeds.
     *
     * @param  array{shipping_name:string, shipping_phone:string, shipping_address:string, shipping_city:string, shipping_postal_code:string, payment_method:string, notes?:?string}  $data
     */
    public function placeOrder(User $user, Cart $cart, array $data): Order
    {
        if ($cart->isEmpty()) {
            throw new CheckoutException('Your bag is empty.');
        }

        $order = DB::transaction(function () use ($user, $cart, $data) {
            $quantities = $cart->raw();
            $products = Product::whereIn('id', array_keys($quantities))
                ->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $lines = [];

            foreach ($quantities as $productId => $qty) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active) {
                    throw new CheckoutException('An item in your bag is no longer available. Please review your bag.');
                }
                if ($product->stock < $qty) {
                    throw new CheckoutException("Only {$product->stock} left of {$product->name}. Please update the quantity.");
                }

                $lineTotal = $product->price * $qty;
                $subtotal += $lineTotal;
                $lines[] = compact('product', 'qty', 'lineTotal');
            }

            [$promo, $discount] = $this->resolvePromo($cart, $subtotal);

            $afterDiscount = $subtotal - $discount;
            $shipping = $afterDiscount >= config('shop.free_shipping_threshold') ? 0 : config('shop.shipping_fee');

            $order = Order::create([
                'number' => $this->nextOrderNumber(),
                'user_id' => $user->id,
                'promo_id' => $promo?->id,
                'promo_code' => $promo?->code,
                'status' => OrderStatus::PendingPayment,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shipping,
                'total' => $afterDiscount + $shipping,
                'payment_method' => PaymentMethod::from($data['payment_method']),
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($lines as ['product' => $product, 'qty' => $qty, 'lineTotal' => $lineTotal]) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ]);

                $this->inventory->adjust($product, -$qty, 'sale', $user, null, $order->number);
            }

            $order->statusHistory()->create([
                'status' => OrderStatus::PendingPayment,
                'user_id' => $user->id,
                'note' => 'Order placed.',
            ]);

            return $order;
        });

        $cart->clear();

        return $order;
    }

    /** @return array{0: ?Promo, 1: int} */
    private function resolvePromo(Cart $cart, int $subtotal): array
    {
        $promo = $cart->promo();
        if (! $promo) {
            return [null, 0];
        }

        // Lock and re-check so two simultaneous checkouts cannot exceed the usage limit.
        $promo = Promo::whereKey($promo->id)->lockForUpdate()->first();
        if (! $promo || $promo->rejectionReason($subtotal) !== null) {
            throw new CheckoutException('Your promo code can no longer be used. Please remove it and try again.');
        }

        $promo->increment('used_count');

        return [$promo, $promo->discountFor($subtotal)];
    }

    private function nextOrderNumber(): string
    {
        do {
            $number = 'NV-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
