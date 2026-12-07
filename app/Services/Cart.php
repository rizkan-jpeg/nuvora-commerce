<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart.
 *
 * Only product IDs, quantities and the promo code are stored in the session.
 * Prices and stock are always re-read from the database, so a cart can never
 * carry a stale or tampered price into checkout.
 */
class Cart
{
    private const KEY = 'cart';

    private ?Collection $lines = null;

    public function __construct(private Session $session) {}

    /** @return array<int,int> product_id => quantity */
    public function raw(): array
    {
        return $this->session->get(self::KEY.'.items', []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $this->ensurePurchasable($product);

        $items = $this->raw();
        $newQty = ($items[$product->id] ?? 0) + $quantity;
        $items[$product->id] = $this->clampQuantity($product, $newQty);

        $this->put($items);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$product->id]);
        } else {
            $this->ensurePurchasable($product);
            $items[$product->id] = $this->clampQuantity($product, $quantity);
        }

        $this->put($items);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);
        $this->put($items);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
        $this->lines = null;
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /**
     * Cart lines with fresh product data. Products that were deleted or
     * deactivated since they were added are dropped silently.
     *
     * @return Collection<int, array{product: Product, quantity: int, line_total: int}>
     */
    public function lines(): Collection
    {
        if ($this->lines !== null) {
            return $this->lines;
        }

        $items = $this->raw();
        $products = Product::query()->active()->with('category')
            ->whereIn('id', array_keys($items))->get()->keyBy('id');

        return $this->lines = collect($items)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(fn ($qty, $id) => [
                'product' => $products[$id],
                'quantity' => $qty,
                'line_total' => $products[$id]->price * $qty,
            ])
            ->values();
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('line_total');
    }

    public function applyPromo(string $code): Promo
    {
        $promo = Promo::where('code', strtoupper(trim($code)))->first();

        if (! $promo) {
            throw new CheckoutException('That promo code does not exist.');
        }

        if ($reason = $promo->rejectionReason($this->subtotal())) {
            throw new CheckoutException($reason);
        }

        $this->session->put(self::KEY.'.promo', $promo->code);

        return $promo;
    }

    public function removePromo(): void
    {
        $this->session->forget(self::KEY.'.promo');
    }

    /** The applied promo, if it is still valid for the current subtotal. */
    public function promo(): ?Promo
    {
        $code = $this->session->get(self::KEY.'.promo');
        if (! $code) {
            return null;
        }

        $promo = Promo::where('code', $code)->first();

        return $promo && $promo->rejectionReason($this->subtotal()) === null ? $promo : null;
    }

    /** @return array{subtotal:int, discount:int, shipping_fee:int, total:int, promo:?Promo, free_shipping_gap:int} */
    public function summary(): array
    {
        $subtotal = $this->subtotal();
        $promo = $this->promo();
        $discount = $promo?->discountFor($subtotal) ?? 0;
        $afterDiscount = $subtotal - $discount;

        $threshold = config('shop.free_shipping_threshold');
        $shipping = ($subtotal === 0 || $afterDiscount >= $threshold) ? 0 : config('shop.shipping_fee');

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_fee' => $shipping,
            'total' => $afterDiscount + $shipping,
            'promo' => $promo,
            'free_shipping_gap' => max(0, $threshold - $afterDiscount),
        ];
    }

    private function ensurePurchasable(Product $product): void
    {
        if (! $product->is_active) {
            throw new CheckoutException("{$product->name} is no longer available.");
        }
        if (! $product->isInStock()) {
            throw new CheckoutException("{$product->name} is out of stock.");
        }
    }

    private function clampQuantity(Product $product, int $quantity): int
    {
        return max(1, min($quantity, $product->stock, config('shop.max_quantity_per_item')));
    }

    private function put(array $items): void
    {
        $this->session->put(self::KEY.'.items', $items);
        $this->lines = null;
    }
}
