@php($fmt = fn ($v) => \App\Support\Money::format($v))
<x-layouts.admin title="Dashboard">
    <p class="mb-5 text-sm text-muted">Last 30 days · revenue counts paid, processing, shipped and delivered orders. All figures come from synthetic demo data.</p>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat label="Revenue" :value="$fmt($totals['revenue'])" :note="$totals['orders'].' paid orders'" />
        <x-admin.stat label="Average order" :value="$fmt($totals['average_order'])" :note="$totals['units'].' units sold'" />
        <x-admin.stat label="To fulfil" :value="$toFulfil" note="Paid or being prepared · view paid →" :href="route('admin.orders.index', ['status' => 'paid'])" />
        <x-admin.stat label="New customers" :value="$newCustomers" :note="$awaitingPayment.' orders awaiting payment'" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="panel min-w-0 p-5 xl:col-span-2" aria-labelledby="rev-heading">
            <div class="mb-4 flex items-center justify-between">
                <h2 id="rev-heading" class="font-medium">Revenue per day</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-[13px] text-muted hover:text-ink">Full report →</a>
            </div>
            <x-admin.bar-chart :days="$daily" />
        </section>

        <section class="panel p-5" aria-labelledby="top-heading">
            <h2 id="top-heading" class="mb-4 font-medium">Top products</h2>
            <ol class="space-y-3 text-sm">
                @forelse ($topProducts as $i => $row)
                    <li class="flex items-baseline gap-3">
                        <span class="w-4 text-muted tabular-nums">{{ $i + 1 }}</span>
                        <span class="flex-1">{{ $row->product_name }}<span class="block text-[12px] text-muted">{{ $row->units }} units</span></span>
                        <span class="tabular-nums">{{ $fmt($row->revenue) }}</span>
                    </li>
                @empty
                    <li class="text-muted">No sales in this period.</li>
                @endforelse
            </ol>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="panel min-w-0 overflow-hidden xl:col-span-2" aria-labelledby="recent-heading">
            <div class="flex items-center justify-between px-5 py-4">
                <h2 id="recent-heading" class="font-medium">Recent orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[13px] text-muted hover:text-ink">All orders →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-admin min-w-[560px]">
                    <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium hover:underline">{{ $order->number }}</a><span class="block text-[12px] text-muted">{{ $order->placed_at->diffForHumans() }}</span></td>
                                <td>{{ $order->user->name }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td class="text-right tabular-nums">{{ $fmt($order->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel p-5" aria-labelledby="low-heading">
            <div class="mb-4 flex items-center justify-between">
                <h2 id="low-heading" class="font-medium">Low stock</h2>
                <a href="{{ route('admin.inventory.index', ['low' => 1]) }}" class="text-[13px] text-muted hover:text-ink">Inventory →</a>
            </div>
            <ul class="space-y-3 text-sm">
                @forelse ($lowStock as $product)
                    <li class="flex items-center justify-between gap-3">
                        <a href="{{ route('admin.inventory.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
                        <span @class(['rounded-sm px-2 py-0.5 text-[12px] font-medium tabular-nums', 'bg-danger-soft text-danger' => $product->stock === 0, 'bg-amber-soft text-amber' => $product->stock > 0])>{{ $product->stock }} left</span>
                    </li>
                @empty
                    <li class="text-muted">All products are above their threshold.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.admin>
