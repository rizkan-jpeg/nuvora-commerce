<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_shop_pages_render(): void
    {
        Product::factory()->count(3)->create(['is_featured' => true]);

        $this->get('/')->assertOk()->assertSee('Objects for');
        $this->get('/shop')->assertOk()->assertSee('3 products');
    }

    public function test_search_matches_name_material_and_sku(): void
    {
        Product::factory()->create(['name' => 'Linen Cushion', 'material' => 'Linen', 'sku' => 'NV-A']);
        Product::factory()->create(['name' => 'Oak Stool', 'material' => 'Oak', 'sku' => 'NV-B']);

        $this->get('/shop?q=linen')->assertSee('Linen Cushion')->assertDontSee('Oak Stool');
        $this->get('/shop?q=NV-B')->assertSee('Oak Stool')->assertDontSee('Linen Cushion');
    }

    public function test_filters_by_category_price_material_and_stock(): void
    {
        $lighting = Category::factory()->create(['slug' => 'lighting']);
        Product::factory()->for($lighting)->create(['name' => 'Cheap Lamp', 'price' => 100000, 'material' => 'Steel']);
        Product::factory()->for($lighting)->create(['name' => 'Fancy Lamp', 'price' => 900000, 'material' => 'Brass']);
        Product::factory()->for($lighting)->stock(0)->create(['name' => 'Gone Lamp', 'price' => 500000, 'material' => 'Steel']);
        Product::factory()->create(['name' => 'Some Bowl', 'price' => 100000]);

        $this->get('/shop/category/lighting')->assertSee('Cheap Lamp')->assertDontSee('Some Bowl');
        $this->get('/shop?min=200000&max=600000')->assertSee('Gone Lamp')->assertDontSee('Cheap Lamp')->assertDontSee('Fancy Lamp');
        $this->get('/shop?material=Steel&in_stock=1')->assertSee('Cheap Lamp')->assertDontSee('Gone Lamp');
    }

    public function test_sorting_by_price(): void
    {
        Product::factory()->create(['name' => 'Mid Item', 'price' => 500000]);
        Product::factory()->create(['name' => 'Low Item', 'price' => 100000]);
        Product::factory()->create(['name' => 'High Item', 'price' => 900000]);

        $this->get('/shop?sort=price_asc')->assertSeeInOrder(['Low Item', 'Mid Item', 'High Item']);
        $this->get('/shop?sort=price_desc')->assertSeeInOrder(['High Item', 'Mid Item', 'Low Item']);
    }

    public function test_invalid_filter_values_are_ignored_not_fatal(): void
    {
        Product::factory()->create(['name' => 'Anything']);

        $this->get('/shop?min=abc&sort=drop-table&in_stock=maybe')->assertOk()->assertSee('Anything');
    }

    public function test_hidden_products_are_not_listed_or_viewable(): void
    {
        $hidden = Product::factory()->inactive()->create(['name' => 'Secret Prototype']);

        $this->get('/shop')->assertDontSee('Secret Prototype');
        $this->get(route('products.show', $hidden))->assertNotFound();
    }

    public function test_product_page_shows_details(): void
    {
        $product = Product::factory()->create(['name' => 'Kala Vase', 'material' => 'Stoneware', 'price' => 545000]);

        $this->get(route('products.show', $product))
            ->assertOk()->assertSee('Kala Vase')->assertSee('Rp 545.000')->assertSee('Stoneware');
    }
}
