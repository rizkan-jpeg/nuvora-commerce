<x-layouts.admin title="Customers">
    <form method="get" class="panel mb-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-56 flex-1"><label for="q" class="field-label">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="field-input" placeholder="Name or email"></div>
        <button class="btn-primary btn-sm">Search</button>
        <a href="{{ route('admin.customers.index') }}" class="btn-ghost btn-sm">Reset</a>
    </form>
    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[700px]">
            <thead><tr><th>Customer</th><th>City</th><th>Joined</th><th class="text-right">Orders</th><th class="text-right">Paid revenue</th><th>Last order</th></tr></thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td><a href="{{ route('admin.customers.show', $customer) }}" class="font-medium hover:underline">{{ $customer->name }}</a><span class="block text-[12px] text-muted">{{ $customer->email }}</span></td>
                        <td>{{ $customer->city ?? '—' }}</td>
                        <td class="whitespace-nowrap text-[13px]">{{ $customer->created_at->format('j M Y') }}</td>
                        <td class="text-right tabular-nums">{{ $customer->orders_count }}</td>
                        <td class="text-right tabular-nums">{{ \App\Support\Money::format((int) $customer->lifetime_value) }}</td>
                        <td class="text-[13px]">{{ $customer->last_order_at ? \Illuminate\Support\Carbon::parse($customer->last_order_at)->format('j M Y') : '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-muted">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $customers->links() }}</div>
</x-layouts.admin>
