<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function shipping(array $overrides = []): array
    {
        return array_merge([
            'shipping_name' => 'Test Buyer', 'shipping_phone' => '0812-0000-0001',
            'shipping_address' => 'Jl. Contoh No. 1', 'shipping_city' => 'Banda Aceh',
            'shipping_postal_code' => '23111', 'payment_method' => 'bank_transfer',
        ], $overrides);
    }

    public function test_guests_can_fill_a_bag(): void
    {
        $product = Product::factory()->create(['name' => 'Linen Cushion', 'price' => 395000]);

        $this->post(route('cart.store', $product), ['quantity' => 2])->assertSessionHas('status');

        $this->get('/bag')->assertOk()->assertSee('Linen Cushion')->assertSee('Rp 790.000');
    }

    public function test_quantity_is_capped_at_available_stock(): void
    {
        $product = Product::factory()->stock(3)->create();

        $this->post(route('cart.store', $product), ['quantity' => 2]);
        $this->post(route('cart.store', $product), ['quantity' => 2]);

        $this->assertSame([$product->id => 3], session('cart.items'));
    }

    public function test_sold_out_and_hidden_products_cannot_be_added(): void
    {
        $soldOut = Product::factory()->stock(0)->create();
        $hidden = Product::factory()->inactive()->create();

        $this->post(route('cart.store', $soldOut))->assertSessionHasErrors('cart');
        $this->post(route('cart.store', $hidden))->assertSessionHasErrors('cart');
        $this->assertNull(session('cart.items'));
    }

    public function test_cart_items_can_be_updated_and_removed(): void
    {
        $product = Product::factory()->create();
        $this->post(route('cart.store', $product));

        $this->patch(route('cart.update', $product), ['quantity' => 4]);
        $this->assertSame(4, session("cart.items.{$product->id}"));

        $this->patch(route('cart.update', $product), ['quantity' => 0]);
        $this->assertSame([], session('cart.items'));
    }

    public function test_checkout_requires_sign_in(): void
    {
        $this->get('/checkout')->assertRedirect(route('login'));
    }

    public function test_checkout_creates_an_order_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->stock(5)->create(['price' => 400000, 'name' => 'Teak Stool']);

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => 2]);
        $response = $this->actingAs($user)->post('/checkout', $this->shipping());

        $order = Order::with('items', 'statusHistory')->sole();
        $response->assertRedirect(route('account.orders.show', $order));

        $this->assertSame(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(800000, $order->subtotal);
        $this->assertSame(config('shop.shipping_fee'), $order->shipping_fee);
        $this->assertSame(800000 + config('shop.shipping_fee'), $order->total);
        $this->assertSame('Teak Stool', $order->items->first()->product_name);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => -2, 'reason' => 'sale', 'reference' => $order->number]);
        $this->assertCount(1, $order->statusHistory);
        $this->assertNull(session('cart'), 'Bag should be empty after checkout.');
    }

    public function test_free_shipping_above_threshold(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => config('shop.free_shipping_threshold')]);

        $this->actingAs($user)->post(route('cart.store', $product));
        $this->actingAs($user)->post('/checkout', $this->shipping());

        $this->assertSame(0, Order::sole()->shipping_fee);
    }

    public function test_checkout_fails_cleanly_when_stock_ran_out_meanwhile(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->stock(2)->create();

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => 2]);
        $product->update(['stock' => 1]); // someone else bought one in the meantime

        $this->actingAs($user)->post('/checkout', $this->shipping())
            ->assertRedirect(route('cart.index'))->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_checkout_validates_delivery_details(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('cart.store', Product::factory()->create()));

        $this->actingAs($user)->post('/checkout', $this->shipping([
            'shipping_name' => '', 'shipping_phone' => 'call me', 'shipping_postal_code' => '123', 'payment_method' => 'credit_card',
        ]))->assertSessionHasErrors(['shipping_name', 'shipping_phone', 'shipping_postal_code', 'payment_method']);

        $this->assertSame(0, Order::count());
    }

    public function test_prices_come_from_the_database_not_the_request(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 500000]);

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => 1, 'price' => 1]);
        $this->actingAs($user)->post('/checkout', $this->shipping(['subtotal' => 1, 'total' => 1]));

        $this->assertSame(500000, Order::sole()->subtotal);
    }

    public function test_valid_promo_is_applied_and_counted(): void
    {
        $user = User::factory()->create();
        Promo::factory()->create(['code' => 'TENOFF', 'type' => 'percent', 'value' => 10, 'max_discount' => 30000]);
        $this->actingAs($user)->post(route('cart.store', Product::factory()->create(['price' => 500000])));

        $this->actingAs($user)->post(route('cart.promo.apply'), ['code' => 'tenoff'])->assertSessionHas('status');
        $this->actingAs($user)->post('/checkout', $this->shipping());

        $order = Order::sole();
        $this->assertSame(30000, $order->discount, '10% of 500.000 is capped at 30.000.');
        $this->assertSame('TENOFF', $order->promo_code);
        $this->assertSame(1, Promo::firstWhere('code', 'TENOFF')->used_count);
    }

    public function test_invalid_promos_are_rejected_with_a_reason(): void
    {
        $this->post(route('cart.store', Product::factory()->create(['price' => 100000])));
        Promo::factory()->create(['code' => 'OLD', 'ends_at' => now()->subDay()]);
        Promo::factory()->create(['code' => 'BIGSPEND', 'min_subtotal' => 1000000]);
        Promo::factory()->create(['code' => 'USEDUP', 'usage_limit' => 1])->forceFill(['used_count' => 1])->save();

        $this->post(route('cart.promo.apply'), ['code' => 'NOPE'])->assertSessionHasErrors(['code' => 'That promo code does not exist.']);
        $this->post(route('cart.promo.apply'), ['code' => 'OLD'])->assertSessionHasErrors(['code' => 'This promo code has expired.']);
        $this->post(route('cart.promo.apply'), ['code' => 'BIGSPEND'])->assertSessionHasErrors('code');
        $this->post(route('cart.promo.apply'), ['code' => 'USEDUP'])->assertSessionHasErrors(['code' => 'This promo code has reached its usage limit.']);
    }

    public function test_wishlist_toggle(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Wool Throw']);

        $this->actingAs($user)->post(route('wishlist.toggle', $product));
        $this->actingAs($user)->get('/wishlist')->assertSee('Wool Throw');

        $this->actingAs($user)->post(route('wishlist.toggle', $product));
        $this->assertSame(0, $user->wishlist()->count());
    }
}
