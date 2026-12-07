<x-layouts.admin title="Promos">
    <x-slot:actions><a href="{{ route('admin.promos.create') }}" class="btn-primary btn-sm">New promo</a></x-slot:actions>
    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[760px]">
            <thead><tr><th>Code</th><th>Discount</th><th>Minimum</th><th>Used</th><th>Valid</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($promos as $promo)
                    @php($reason = $promo->rejectionReason(PHP_INT_MAX))
                    <tr>
                        <td><span class="font-mono font-medium">{{ $promo->code }}</span><span class="block text-[12px] text-muted">{{ $promo->description }}</span></td>
                        <td>{{ $promo->label() }}@if ($promo->max_discount)<span class="block text-[12px] text-muted">max {{ \App\Support\Money::format($promo->max_discount) }}</span>@endif</td>
                        <td class="tabular-nums">{{ $promo->min_subtotal ? \App\Support\Money::format($promo->min_subtotal) : '—' }}</td>
                        <td class="tabular-nums">{{ $promo->used_count }}{{ $promo->usage_limit ? ' / '.$promo->usage_limit : '' }}</td>
                        <td class="text-[13px] whitespace-nowrap">{{ $promo->starts_at?->format('j M Y') ?? 'Any time' }} – {{ $promo->ends_at?->format('j M Y') ?? 'no end' }}</td>
                        <td>@if ($reason)<span class="text-[13px] text-muted" title="{{ $reason }}">Not usable</span>@else<span class="text-[13px] text-forest">Live</span>@endif</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.promos.edit', $promo) }}" class="btn-ghost btn-sm">Edit</a>
                            <form method="post" action="{{ route('admin.promos.destroy', $promo) }}" class="inline" data-confirm="Delete promo {{ $promo->code }}?">@csrf @method('delete')<button class="btn-ghost btn-sm text-danger">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-muted">No promos yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $promos->links() }}</div>
</x-layouts.admin>
