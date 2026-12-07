<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function placeOrder(User $user, Product $product, int $qty = 1): Order
    {
        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => $qty]);
        $this->actingAs($user)->post('/checkout', [
            'shipping_name' => 'Buyer', 'shipping_phone' => '0812-0000-0001', 'shipping_address' => 'Jl. Contoh 1',
            'shipping_city' => 'Banda Aceh', 'shipping_postal_code' => '23111', 'payment_method' => 'ewallet',
        ]);

        return Order::latest('id')->firstOrFail();
    }

    public function test_customer_can_simulate_payment_for_their_own_order(): void
    {
        $user = User::factory()->create();
        $order = $this->placeOrder($user, Product::factory()->create());

        $this->actingAs($user)->post(route('account.orders.pay', $order))->assertSessionHas('status');

        $order->refresh();
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_customers_cannot_see_or_pay_other_peoples_orders(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $order = $this->placeOrder($owner, Product::factory()->create());

        $this->actingAs($stranger)->get(route('account.orders.show', $order))->assertForbidden();
        $this->actingAs($stranger)->post(route('account.orders.pay', $order))->assertForbidden();
        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
    }

    public function test_paid_orders_cannot_be_paid_again_or_cancelled_by_customer(): void
    {
        $user = User::factory()->create();
        $order = $this->placeOrder($user, Product::factory()->create());
        $this->actingAs($user)->post(route('account.orders.pay', $order));

        $this->actingAs($user)->post(route('account.orders.pay', $order))->assertForbidden();
        $this->actingAs($user)->post(route('account.orders.cancel', $order))->assertForbidden();
    }

    public function test_cancelling_returns_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->stock(4)->create();
        $order = $this->placeOrder($user, $product, 3);
        $this->assertSame(1, $product->fresh()->stock);

        $this->actingAs($user)->post(route('account.orders.cancel', $order));

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(4, $product->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => 3, 'reason' => 'cancellation']);
    }

    public function test_admin_moves_order_through_allowed_statuses_only(): void
    {
        $admin = User::factory()->admin()->create();
        $order = $this->placeOrder(User::factory()->create(), Product::factory()->create());

        // Cannot skip from awaiting payment straight to shipped.
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'shipped'])->assertSessionHasErrors('status');

        foreach (['paid', 'processing', 'shipped', 'delivered'] as $status) {
            $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => $status])->assertSessionHasNoErrors();
        }

        $order->refresh();
        $this->assertSame(OrderStatus::Delivered, $order->status);
        $this->assertNotNull($order->tracking_number);
        $this->assertCount(5, $order->statusHistory);

        // Delivered is final.
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])->assertSessionHasErrors('status');
    }

    public function test_guest_tracking_needs_number_and_matching_email(): void
    {
        $user = User::factory()->create(['email' => 'buyer@example.com']);
        $order = $this->placeOrder($user, Product::factory()->create());
        auth()->logout();

        $this->post('/track', ['number' => $order->number, 'email' => 'buyer@example.com'])->assertOk()->assertSee('Awaiting payment');
        $this->post('/track', ['number' => $order->number, 'email' => 'someone@example.com'])
            ->assertRedirect(route('track.create'))->assertSessionHasErrors('number');
        $this->followingRedirects()->post('/track', ['number' => $order->number, 'email' => 'someone@example.com'])
            ->assertSee('We could not find an order');
    }
}
