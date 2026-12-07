<x-layouts.admin title="Orders">
    <nav class="mb-5 flex flex-wrap gap-2 text-[13px]" aria-label="Filter by status">
        <a href="{{ route('admin.orders.index') }}" @class(['rounded-sm border px-3 py-1.5', 'border-ink bg-ink text-paper' => empty($filters['status']), 'border-line bg-white hover:border-ink' => ! empty($filters['status'])])>All <span class="opacity-60">{{ $counts->sum() }}</span></a>
        @foreach (\App\Enums\OrderStatus::cases() as $status)
            <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}" @class(['rounded-sm border px-3 py-1.5', 'border-ink bg-ink text-paper' => ($filters['status'] ?? null) === $status->value, 'border-line bg-white hover:border-ink' => ($filters['status'] ?? null) !== $status->value])>{{ $status->label() }} <span class="opacity-60">{{ $counts[$status->value] ?? 0 }}</span></a>
        @endforeach
    </nav>

    <form method="get" class="panel mb-5 flex flex-wrap items-end gap-3 p-4">
        <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
        <div class="min-w-56 flex-1"><label for="q" class="field-label">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="field-input" placeholder="Order number, name or email"></div>
        <div><label for="from" class="field-label">From</label><input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field-input"></div>
        <div><label for="to" class="field-label">To</label><input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field-input"></div>
        <button class="btn-primary btn-sm">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-ghost btn-sm">Reset</a>
        @error('to')<p class="field-error w-full">{{ $message }}</p>@enderror
    </form>

    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[760px]">
            <thead><tr><th>Order</th><th>Placed</th><th>Customer</th><th>Items</th><th>Payment</th><th>Status</th><th class="text-right">Total</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium whitespace-nowrap hover:underline">{{ $order->number }}</a></td>
                        <td class="whitespace-nowrap">{{ $order->placed_at->format('j M Y, H:i') }}</td>
                        <td>{{ $order->user->name }}<span class="block text-[12px] text-muted">{{ $order->user->email }}</span></td>
                        <td>{{ $order->items_count }}</td>
                        <td class="text-[13px] text-muted">{{ Str::before($order->payment_method->label(), ' (') }}</td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td class="text-right tabular-nums">{{ \App\Support\Money::format($order->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-muted">No orders match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $orders->links() }}</div>
</x-layouts.admin>
