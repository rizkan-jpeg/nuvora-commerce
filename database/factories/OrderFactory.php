<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(5, 100) * 10000;

        return [
            'number' => 'NV-TEST-'.strtoupper(Str::random(6)),
            'user_id' => User::factory(),
            'status' => 'pending_payment',
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_fee' => 25000,
            'total' => $subtotal + 25000,
            'payment_method' => 'bank_transfer',
            'shipping_name' => fake()->name(),
            'shipping_phone' => '0812-0000-0000',
            'shipping_address' => 'Jl. Contoh No. 1',
            'shipping_city' => 'Banda Aceh',
            'shipping_postal_code' => '23111',
            'placed_at' => now(),
        ];
    }
}
