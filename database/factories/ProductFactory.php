<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Support\ProductArt;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(2, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->randomNumber(5),
            'sku' => 'NV-'.strtoupper(Str::random(6)),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(10, 500) * 10000,
            'compare_at_price' => null,
            'stock' => 20,
            'low_stock_threshold' => 5,
            'material' => fake()->randomElement(['Teak', 'Linen', 'Stoneware']),
            'art_shape' => fake()->randomElement(ProductArt::SHAPES),
            'art_tone' => fake()->randomElement(array_keys(ProductArt::TONES)),
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function stock(int $stock): static
    {
        return $this->state(fn () => ['stock' => $stock]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
