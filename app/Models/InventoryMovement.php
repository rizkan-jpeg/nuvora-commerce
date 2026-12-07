<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    public const UPDATED_AT = null;

    public const REASONS = [
        'restock' => 'Restock',
        'adjustment' => 'Manual adjustment',
        'sale' => 'Sale',
        'cancellation' => 'Order cancelled',
        'initial' => 'Initial stock',
    ];

    protected $fillable = ['product_id', 'user_id', 'change', 'stock_after', 'reason', 'note', 'reference'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
