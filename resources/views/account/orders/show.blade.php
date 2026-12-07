<x-layouts.shop :title="'Order '.$order->number">
    <div class="container-shop pt-10">
        <a href="{{ route('account.orders.index') }}" class="text-sm text-muted hover:text-ink">← All orders</a>
        <div class="mt-4 flex flex-wrap items-center gap-4">
            <h1 class="text-3xl font-medium tracking-tight sm:text-4xl">{{ $order->number }}</h1>
            <x-status-badge :status="$order->status" class="text-[13px]" />
        </div>
        <p class="mt-2 text-sm text-muted">Placed {{ $order->placed_at->format('j F Y, H:i') }} · {{ $order->payment_method->label() }}</p>

        @can('pay', $order)
            <section class="mt-8 flex flex-wrap items-center gap-4 border border-amber/30 bg-amber-soft px-6 py-5" aria-labelledby="pay-heading">
                <div class="flex-1">
                    <h2 id="pay-heading" class="font-medium">Awaiting payment — {{ \App\Support\Money::format($order->total) }}</h2>
                    <p class="mt-1 text-[13px] text-ink-soft">This store is a demo. Pressing “Simulate payment” marks the order as paid; no money moves and no gateway is contacted.</p>
                </div>
                <form method="post" action="{{ route('account.orders.pay', $order) }}">
                    @csrf
                    <button class="btn-primary">Simulate payment</button>
                </form>
                <form method="post" action="{{ route('account.orders.cancel', $order) }}" data-confirm="Cancel order {{ $order->number }}? Items go back to stock.">
                    @csrf
                    <button class="btn-ghost">Cancel order</button>
                </form>
            </section>
        @endcan

        <div class="mt-10 grid gap-12 lg:grid-cols-[1fr_340px]">
            <div>
                <h2 class="text-lg font-medium">Items</h2>
                <ul class="mt-4 divide-y divide-line border-y border-line">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-4 py-4 text-sm">
                            @if ($item->product)
                                <x-shop.product-art :product="$item->product" class="aspect-[4/5] w-14 shrink-0" />
                            @endif
                            <div class="flex-1">
                                <p class="font-medium">{{ $item->product_name }}</p>
                                <p class="text-[13px] text-muted">{{ $item->product_sku }} · {{ \App\Support\Money::format($item->unit_price) }} × {{ $item->quantity }}</p>
                            </div>
                            <p>{{ \App\Support\Money::format($item->line_total) }}</p>
                        </li>
                    @endforeach
                </ul>
                <x-shop.summary :summary="['subtotal' => $order->subtotal, 'discount' => $order->discount, 'shipping_fee' => $order->shipping_fee, 'total' => $order->total, 'promo' => null]" class="mt-6 ml-auto max-w-xs" />
                @if ($order->promo_code)<p class="mt-2 text-right text-[13px] text-muted">Promo {{ $order->promo_code }}</p>@endif

                <h2 class="mt-12 text-lg font-medium">Delivery</h2>
                <address class="mt-3 text-sm leading-relaxed not-italic">
                    {{ $order->shipping_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>{{ $order->shipping_phone }}
                </address>
                @if ($order->notes)<p class="mt-3 text-sm text-muted">Note: {{ $order->notes }}</p>@endif
            </div>

            <aside class="h-fit bg-white p-6">
                <h2 class="text-lg font-medium">Tracking</h2>
                @if ($order->tracking_number)<p class="mt-1 text-[13px] text-muted">Courier ref. {{ $order->tracking_number }} (simulated)</p>@endif
                <x-shop.tracking :order="$order" class="mt-6" />
            </aside>
        </div>
    </div>
</x-layouts.shop>
