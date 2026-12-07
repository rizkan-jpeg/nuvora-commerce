<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\PromoType;
use App\Models\Promo;
use PHPUnit\Framework\TestCase;

class PromoTest extends TestCase
{
    public function test_percentage_discount_respects_cap(): void
    {
        $promo = new Promo(['type' => PromoType::Percent, 'value' => 10, 'max_discount' => 50000]);

        $this->assertSame(20000, $promo->discountFor(200000));
        $this->assertSame(50000, $promo->discountFor(2000000));
    }

    public function test_fixed_discount_never_exceeds_subtotal(): void
    {
        $promo = new Promo(['type' => PromoType::Fixed, 'value' => 100000]);

        $this->assertSame(100000, $promo->discountFor(300000));
        $this->assertSame(40000, $promo->discountFor(40000));
    }

    public function test_order_status_transitions(): void
    {
        $this->assertTrue(OrderStatus::PendingPayment->canTransitionTo(OrderStatus::Paid));
        $this->assertFalse(OrderStatus::PendingPayment->canTransitionTo(OrderStatus::Delivered));
        $this->assertFalse(OrderStatus::Shipped->canTransitionTo(OrderStatus::Cancelled));
        $this->assertSame([], OrderStatus::Delivered->allowedTransitions());
    }
}
