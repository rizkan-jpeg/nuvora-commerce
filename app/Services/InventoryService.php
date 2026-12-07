<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Change a product's stock by $change (positive or negative) and log it.
     * Must be called inside a transaction when combined with other writes;
     * it locks the product row itself when called on its own.
     */
    public function adjust(Product $product, int $change, string $reason, ?User $user = null, ?string $note = null, ?string $reference = null): InventoryMovement
    {
        return DB::transaction(function () use ($product, $change, $reason, $user, $note, $reference) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $newStock = $locked->stock + $change;

            if ($newStock < 0) {
                throw new CheckoutException("Not enough stock for {$locked->name} (available: {$locked->stock}).");
            }

            $locked->update(['stock' => $newStock]);
            $product->stock = $newStock;

            return InventoryMovement::create([
                'product_id' => $locked->id,
                'user_id' => $user?->id,
                'change' => $change,
                'stock_after' => $newStock,
                'reason' => $reason,
                'note' => $note,
                'reference' => $reference,
            ]);
        });
    }
}
