<x-layouts.admin :title="$customer->name">
    <a href="{{ route('admin.customers.index') }}" class="text-sm text-muted hover:text-ink">← Customers</a>
    <div class="mt-4 grid gap-6 xl:grid-cols-3">
        <section class="panel p-5 text-sm">
            <h2 class="font-medium">Contact</h2>
            <p class="mt-3">{{ $customer->email }}<br>{{ $customer->phone ?? 'No phone' }}</p>
            <h2 class="mt-5 font-medium">Address</h2>
            <p class="mt-2 text-ink-soft">{{ $customer->address_line ?? 'Not saved' }}@if ($customer->city)<br>{{ $customer->city }} {{ $customer->postal_code }}@endif</p>
            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-line pt-5">
                <div><dt class="text-[12px] text-muted uppercase">Paid revenue</dt><dd class="mt-1 font-semibold tabular-nums">{{ \App\Support\Money::format($lifetimeValue) }}</dd></div>
                <div><dt class="text-[12px] text-muted uppercase">Orders</dt><dd class="mt-1 font-semibold">{{ $orders->count() }}</dd></div>
                <div><dt class="text-[12px] text-muted uppercase">Wishlist</dt><dd class="mt-1 font-semibold">{{ $wishlistCount }}</dd></div>
                <div><dt class="text-[12px] text-muted uppercase">Joined</dt><dd class="mt-1 font-semibold">{{ $customer->created_at->format('M Y') }}</dd></div>
            </dl>
        </section>
        <section class="panel overflow-x-auto xl:col-span-2">
            <h2 class="px-5 py-4 font-medium">Orders</h2>
            <table class="table-admin min-w-[520px]">
                <thead><tr><th>Order</th><th>Placed</th><th>Items</th><th>Status</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium hover:underline">{{ $order->number }}</a></td>
                            <td class="text-[13px]">{{ $order->placed_at->format('j M Y') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="text-right tabular-nums">{{ \App\Support\Money::format($order->total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-muted">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.admin>
