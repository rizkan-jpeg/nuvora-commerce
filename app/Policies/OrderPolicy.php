<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    /** Customers can pay (simulated) or cancel only their own unpaid orders. */
    public function pay(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === OrderStatus::PendingPayment;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $this->pay($user, $order);
    }
}
