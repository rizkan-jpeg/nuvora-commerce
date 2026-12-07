@php($fmt = fn ($v) => \App\Support\Money::format($v))
<x-layouts.admin title="Sales report">
    <x-slot:actions>
        <a href="{{ route('admin.reports.export', ['from' => $report->from->toDateString(), 'to' => $report->to->toDateString()]) }}" class="btn-secondary btn-sm">Export CSV</a>
    </x-slot:actions>

    <form method="get" class="panel mb-5 flex flex-wrap items-end gap-3 p-4">
        <div><label for="from" class="field-label">From</label><input id="from" type="date" name="from" value="{{ $report->from->toDateString() }}" class="field-input"></div>
        <div><label for="to" class="field-label">To</label><input id="to" type="date" name="to" value="{{ $report->to->toDateString() }}" max="{{ today()->toDateString() }}" class="field-input"></div>
        <button class="btn-primary btn-sm">Update</button>
        <a href="{{ route('admin.reports.index') }}" class="btn-ghost btn-sm">Last 30 days</a>
        @error('to')<p class="field-error w-full">{{ $message }}</p>@enderror
        <p class="w-full text-[12px] text-muted">Synthetic demo data. Revenue counts orders that were paid (including processing, shipped and delivered); cancelled and unpaid orders are excluded.</p>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat label="Revenue" :value="$fmt($totals['revenue'])" />
        <x-admin.stat label="Paid orders" :value="$totals['orders']" />
        <x-admin.stat label="Average order" :value="$fmt($totals['average_order'])" />
        <x-admin.stat label="Discounts given" :value="$fmt($totals['discounts'])" :note="$totals['units'].' units sold'" />
    </div>

    <section class="panel mt-6 min-w-0 p-5">
        <h2 class="mb-4 font-medium">Revenue per day · {{ $report->from->format('j M Y') }} – {{ $report->to->format('j M Y') }}</h2>
        <x-admin.bar-chart :days="$daily" />
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="panel overflow-x-auto">
            <h2 class="px-5 py-4 font-medium">Top products</h2>
            <table class="table-admin">
                <thead><tr><th>Product</th><th class="text-right">Units</th><th class="text-right">Revenue</th></tr></thead>
                <tbody>
                    @forelse ($topProducts as $row)
                        <tr><td>{{ $row->product_name }}<span class="block text-[12px] text-muted">{{ $row->product_sku }}</span></td><td class="text-right tabular-nums">{{ $row->units }}</td><td class="text-right tabular-nums">{{ $fmt($row->revenue) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-muted">No sales in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <section class="panel overflow-x-auto">
            <h2 class="px-5 py-4 font-medium">By category</h2>
            @php($catTotal = max(1, $byCategory->sum('revenue')))
            <table class="table-admin">
                <thead><tr><th>Category</th><th class="text-right">Units</th><th class="text-right">Revenue</th><th class="w-32">Share</th></tr></thead>
                <tbody>
                    @forelse ($byCategory as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td class="text-right tabular-nums">{{ $row->units }}</td>
                            <td class="text-right tabular-nums">{{ $fmt($row->revenue) }}</td>
                            <td><div class="h-2 bg-paper-deep" title="{{ round($row->revenue / $catTotal * 100) }}%"><div class="h-2 bg-ink" style="width: {{ round($row->revenue / $catTotal * 100, 1) }}%"></div></div><span class="sr-only">{{ round($row->revenue / $catTotal * 100) }}%</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-muted">No sales in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.admin>
