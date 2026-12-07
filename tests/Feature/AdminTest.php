<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Pelita Lamp', 'sku' => 'nv-lgt-9001', 'summary' => 'A lamp.', 'description' => 'A lamp with a shade.',
            'price' => 1150000, 'stock' => 12, 'low_stock_threshold' => 3,
            'art_shape' => 'lamp', 'art_tone' => 'oat', 'is_active' => '1',
        ], $overrides);
    }

    public function test_guests_and_customers_are_kept_out_of_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $customer = User::factory()->create();
        foreach (['/admin', '/admin/products', '/admin/orders', '/admin/customers', '/admin/reports', '/admin/promos'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
        $this->actingAs($customer)->post('/admin/products', $this->productPayload())->assertForbidden();
    }

    public function test_every_admin_page_renders(): void
    {
        $this->seed();
        $admin = User::firstWhere('email', 'admin@nuvora.test');
        $product = Product::first();
        $order = Order::first();
        $customer = User::customers()->first();

        foreach ([
            '/admin', '/admin/products', '/admin/products/create', "/admin/products/{$product->slug}/edit",
            '/admin/categories', '/admin/categories/create', '/admin/inventory', "/admin/inventory/{$product->slug}",
            '/admin/orders', "/admin/orders/{$order->number}", '/admin/customers', "/admin/customers/{$customer->id}",
            '/admin/promos', '/admin/promos/create', '/admin/reports', '/admin/reports?from='.now()->subDays(60)->toDateString().'&to='.now()->toDateString(),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_creates_a_product_with_logged_opening_stock(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->productPayload())
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstWhere('slug', 'pelita-lamp');
        $this->assertSame('NV-LGT-9001', $product->sku, 'SKU is normalised to uppercase.');
        $this->assertSame(12, $product->stock);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => 12, 'reason' => 'initial']);
    }

    public function test_product_validation(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->productPayload([
            'name' => '', 'price' => 5, 'compare_at_price' => 1, 'sku' => 'bad sku!', 'art_shape' => 'spaceship',
        ]))->assertSessionHasErrors(['name', 'price', 'sku', 'art_shape']);

        $this->assertSame(0, Product::count());
    }

    public function test_stock_cannot_be_edited_directly_on_update(): void
    {
        $product = Product::factory()->stock(5)->create();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $this->productPayload(['stock' => 999, 'sku' => $product->sku]))
            ->assertSessionHasErrors('stock');
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_product_image_upload_accepts_images_and_rejects_other_files(): void
    {
        Storage::fake('public');
        $product = Product::factory()->create();
        $payload = fn ($file) => collect($this->productPayload(['sku' => $product->sku, 'category_id' => $product->category_id, 'image' => $file]))->except('stock')->all();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $payload(UploadedFile::fake()->create('evil.php', 10, 'application/x-php')))
            ->assertSessionHasErrors('image');

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $payload(UploadedFile::fake()->image('photo.jpg', 800, 1000)))
            ->assertSessionHasNoErrors();

        $path = $product->fresh()->image_path;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_products_with_orders_are_hidden_instead_of_deleted(): void
    {
        $sold = Product::factory()->create();
        $unsold = Product::factory()->create();
        $order = Order::factory()->create();
        $order->items()->create(['product_id' => $sold->id, 'product_name' => $sold->name, 'product_sku' => $sold->sku, 'unit_price' => 1, 'quantity' => 1, 'line_total' => 1]);

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $sold));
        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $unsold));

        $this->assertFalse($sold->fresh()->is_active);
        $this->assertNull($unsold->fresh());
    }

    public function test_inventory_adjustments_are_logged_and_cannot_go_negative(): void
    {
        $product = Product::factory()->stock(3)->create();

        $this->actingAs($this->admin)->post(route('admin.inventory.store', $product), ['change' => 10, 'reason' => 'restock', 'note' => 'Delivery'])
            ->assertSessionHasNoErrors();
        $this->assertSame(13, $product->fresh()->stock);

        $this->actingAs($this->admin)->post(route('admin.inventory.store', $product), ['change' => -20, 'reason' => 'adjustment'])
            ->assertSessionHasErrors('change');
        $this->actingAs($this->admin)->post(route('admin.inventory.store', $product), ['change' => -2, 'reason' => 'restock'])
            ->assertSessionHasErrors('change');

        $this->assertSame(13, $product->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => 10, 'stock_after' => 13, 'user_id' => $this->admin->id]);
    }

    public function test_categories_with_products_cannot_be_deleted(): void
    {
        $used = Category::factory()->create();
        Product::factory()->for($used)->create();
        $empty = Category::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $used))->assertSessionHasErrors('category');
        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $empty));

        $this->assertNotNull($used->fresh());
        $this->assertNull($empty->fresh());
    }

    public function test_promo_crud_and_validation(): void
    {
        $this->actingAs($this->admin)->post('/admin/promos', ['code' => 'summer 5', 'type' => 'percent', 'value' => 95, 'min_subtotal' => 0])
            ->assertSessionHasErrors(['code', 'value']);

        $this->actingAs($this->admin)->post('/admin/promos', ['code' => 'summer5', 'type' => 'fixed', 'value' => 50000, 'min_subtotal' => 0, 'is_active' => '1'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('promos', ['code' => 'SUMMER5', 'type' => 'fixed']);
    }

    public function test_sales_report_counts_only_paid_orders_and_exports_csv(): void
    {
        Order::factory()->create(['status' => 'delivered', 'total' => 300000, 'placed_at' => now()]);
        Order::factory()->create(['status' => 'cancelled', 'total' => 999000, 'placed_at' => now()]);
        Order::factory()->create(['status' => 'pending_payment', 'total' => 777000, 'placed_at' => now()]);

        $this->actingAs($this->admin)->get('/admin/reports')->assertSee('Rp 300.000')->assertDontSee('Rp 999.000');

        $csv = $this->actingAs($this->admin)->get('/admin/reports/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('date,orders,revenue_idr', $csv);
        $this->assertStringContainsString(now()->toDateString().',1,300000', $csv);
    }
}
