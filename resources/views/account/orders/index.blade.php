<x-layouts.shop title="My orders">
    <div class="container-shop pt-10">
        <h1 class="font-display text-5xl">Hello, {{ Str::before(auth()->user()->name, ' ') }}</h1>
        <x-account-nav class="mt-8" />

        @if ($orders->isEmpty())
            <div class="mt-10 border border-dashed border-line-strong px-6 py-16 text-center">
                <p class="font-display text-3xl">No orders yet.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Start shopping</a>
            </div>
        @else
            <div class="mt-8 overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="text-[12px] tracking-wide text-muted uppercase">
                        <tr class="border-b border-line"><th class="py-3 font-medium">Order</th><th class="font-medium">Placed</th><th class="font-medium">Items</th><th class="font-medium">Status</th><th class="text-right font-medium">Total</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="border-b border-line">
                                <td class="py-4"><a href="{{ route('account.orders.show', $order) }}" class="font-medium underline-offset-4 hover:underline">{{ $order->number }}</a></td>
                                <td>{{ $order->placed_at->format('j M Y') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td class="text-right">{{ \App\Support\Money::format($order->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </div>
</x-layouts.shop>
