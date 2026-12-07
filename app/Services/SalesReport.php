<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates for the dashboard and the reports page.
 * Revenue = orders that were paid (paid, processing, shipped, delivered).
 */
class SalesReport
{
    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
    ) {}

    public static function lastDays(int $days): self
    {
        $to = CarbonImmutable::today()->endOfDay();

        return new self($to->subDays($days - 1)->startOfDay(), $to);
    }

    private function orders()
    {
        return Order::revenue()->whereBetween('placed_at', [$this->from, $this->to]);
    }

    public function totals(): array
    {
        $row = $this->orders()->selectRaw('count(*) as orders, coalesce(sum(total),0) as revenue, coalesce(sum(discount),0) as discounts')->first();
        $units = OrderItem::whereIn('order_id', $this->orders()->select('id'))->sum('quantity');

        return [
            'orders' => (int) $row->orders,
            'revenue' => (int) $row->revenue,
            'discounts' => (int) $row->discounts,
            'units' => (int) $units,
            'average_order' => $row->orders ? intdiv((int) $row->revenue, (int) $row->orders) : 0,
        ];
    }

    /** @return Collection<int, array{date: string, label: string, revenue: int, orders: int}> one entry per day, zero-filled */
    public function daily(): Collection
    {
        $rows = $this->orders()
            ->selectRaw('date(placed_at) as day, sum(total) as revenue, count(*) as orders')
            ->groupBy('day')->get()->keyBy(fn ($r) => (string) $r->day);

        return collect(CarbonPeriod::create($this->from, '1 day', $this->to->startOfDay()))
            ->map(fn ($date) => [
                'date' => $date->toDateString(),
                'label' => $date->format('j M'),
                'revenue' => (int) ($rows[$date->toDateString()]->revenue ?? 0),
                'orders' => (int) ($rows[$date->toDateString()]->orders ?? 0),
            ])->values();
    }

    public function topProducts(int $limit = 5): Collection
    {
        return OrderItem::whereIn('order_id', $this->orders()->select('id'))
            ->selectRaw('product_name, product_sku, sum(quantity) as units, sum(line_total) as revenue')
            ->groupBy('product_name', 'product_sku')
            ->orderByDesc('revenue')->limit($limit)->get();
    }

    public function byCategory(): Collection
    {
        return OrderItem::query()
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereIn('order_items.order_id', $this->orders()->select('id'))
            ->select('categories.name', DB::raw('sum(order_items.line_total) as revenue'), DB::raw('sum(order_items.quantity) as units'))
            ->groupBy('categories.name')
            ->orderByDesc('revenue')->get();
    }
}
