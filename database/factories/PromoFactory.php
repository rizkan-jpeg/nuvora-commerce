<?php

namespace Database\Factories;

use App\Models\Promo;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Promo> */
class PromoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('TEST##??')),
            'type' => 'percent',
            'value' => 10,
            'max_discount' => null,
            'min_subtotal' => 0,
            'usage_limit' => null,
            'starts_at' => null,
            'ends_at' => null,
            'is_active' => true,
        ];
    }
}
