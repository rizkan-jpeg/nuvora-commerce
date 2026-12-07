<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderStatusService
{
    public function __construct(private InventoryService $inventory) {}

    public function transition(Order $order, OrderStatus $next, ?User $actor = null, ?string $note = null): Order
    {
        if (! $order->status->canTransitionTo($next)) {
            throw new CheckoutException("An order that is “{$order->status->label()}” cannot be changed to “{$next->label()}”.");
        }

        DB::transaction(function () use ($order, $next, $actor, $note) {
            $changes = ['status' => $next];

            if ($next === OrderStatus::Paid) {
                $changes['paid_at'] = now();
            }
            if ($next === OrderStatus::Shipped && ! $order->tracking_number) {
                $changes['tracking_number'] = 'NVX'.Str::upper(Str::random(9));
            }

            if ($next === OrderStatus::Cancelled) {
                foreach ($order->items()->with('product')->get() as $item) {
                    if ($item->product) {
                        $this->inventory->adjust($item->product, $item->quantity, 'cancellation', $actor, null, $order->number);
                    }
                }
                if ($order->promo_id) {
                    $order->promo()->where('used_count', '>', 0)->decrement('used_count');
                }
            }

            $order->update($changes);
            $order->statusHistory()->create([
                'status' => $next,
                'user_id' => $actor?->id,
                'note' => $note,
            ]);
        });

        return $order->refresh();
    }
}
