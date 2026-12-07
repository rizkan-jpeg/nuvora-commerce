@props(['days', 'label' => 'Revenue per day'])
{{-- Dependency-free bar chart. Each bar has a title tooltip and the data is repeated in an accessible table. --}}
@php
    $max = max(1, $days->max('revenue'));
    $fmt = fn ($v) => \App\Support\Money::format($v);
    $every = max(1, (int) ceil($days->count() / 8));
@endphp
<figure {{ $attributes }}>
    <figcaption class="sr-only">{{ $label }}</figcaption>
    <div class="flex h-48 items-end gap-[3px]" aria-hidden="true">
        @foreach ($days as $day)
            <div class="group relative flex h-full flex-1 items-end">
                <div class="w-full rounded-t-[2px] bg-ink/85 transition-colors group-hover:bg-clay" style="height: {{ max($day['revenue'] > 0 ? 2 : 0, round($day['revenue'] / $max * 100, 1)) }}%"></div>
                <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden -translate-x-1/2 rounded-sm bg-ink px-2 py-1 text-[11px] whitespace-nowrap text-paper group-hover:block">
                    {{ $day['label'] }} · {{ $fmt($day['revenue']) }} · {{ $day['orders'] }} {{ Str::plural('order', $day['orders']) }}
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-2 flex gap-[3px] overflow-hidden text-[10px] text-muted" aria-hidden="true">
        @foreach ($days as $i => $day)
            <span class="w-0 flex-1 overflow-visible whitespace-nowrap">{{ $i % $every === 0 ? $day['label'] : '' }}</span>
        @endforeach
    </div>
    <details class="mt-3 text-[13px]">
        <summary class="cursor-pointer text-muted hover:text-ink">Show data table</summary>
        <table class="mt-2 w-full text-left">
            <thead><tr class="text-muted"><th class="py-1 font-medium">Date</th><th class="font-medium">Orders</th><th class="text-right font-medium">Revenue</th></tr></thead>
            <tbody>
                @foreach ($days as $day)
                    <tr class="border-t border-line"><td class="py-1">{{ $day['label'] }}</td><td>{{ $day['orders'] }}</td><td class="text-right tabular-nums">{{ $fmt($day['revenue']) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </details>
</figure>
