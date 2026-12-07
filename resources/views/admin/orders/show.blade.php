@php($fmt = fn ($v) => \App\Support\Money::format($v))
<x-layouts.admin :title="'Order '.$order->number">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-muted hover:text-ink">← Orders</a>

    <div class="mt-4 grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <section class="panel p-5">
                <div class="flex flex-wrap items-center gap-3">
                    <x-status-badge :status="$order->status" class="text-[13px]" />
                    <span class="text-sm text-muted">Placed {{ $order->placed_at->format('j M Y, H:i') }}</span>
                    @if ($order->paid_at)<span class="text-sm text-muted">· Paid {{ $order->paid_at->format('j M Y, H:i') }}</span>@endif
                </div>
                <table class="table-admin mt-5">
                    <thead><tr><th>Product</th><th>SKU</th><th class="text-right">Unit</th><th class="text-right">Qty</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>@if ($item->product)<a href="{{ route('admin.products.edit', $item->product) }}" class="hover:underline">{{ $item->product_name }}</a>@else{{ $item->product_name }} <span class="text-[12px] text-muted">(deleted)</span>@endif</td>
                                <td class="text-[13px] text-muted">{{ $item->product_sku }}</td>
                                <td class="text-right tabular-nums">{{ $fmt($item->unit_price) }}</td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right tabular-nums">{{ $fmt($item->line_total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <dl class="mt-4 ml-auto max-w-xs space-y-1.5 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd class="tabular-nums">{{ $fmt($order->subtotal) }}</dd></div>
                    @if ($order->discount)<div class="flex justify-between text-forest"><dt>Discount ({{ $order->promo_code }})</dt><dd class="tabular-nums">− {{ $fmt($order->discount) }}</dd></div>@endif
                    <div class="flex justify-between"><dt class="text-muted">Shipping</dt><dd class="tabular-nums">{{ $order->shipping_fee ? $fmt($order->shipping_fee) : 'Free' }}</dd></div>
                    <div class="flex justify-between border-t border-line pt-2 font-semibold"><dt>Total</dt><dd class="tabular-nums">{{ $fmt($order->total) }}</dd></div>
                </dl>
            </section>

            <section class="panel p-5">
                <h2 class="font-medium">Status history</h2>
                <ol class="mt-4 space-y-3 text-sm">
                    @foreach ($order->statusHistory as $entry)
                        <li class="flex flex-wrap items-baseline gap-x-3">
                            <span class="w-36 text-[13px] text-muted tabular-nums">{{ $entry->created_at->format('j M Y, H:i') }}</span>
                            <x-status-badge :status="$entry->status" />
                            <span class="text-muted">{{ $entry->note }}@if ($entry->user) — {{ $entry->user->name }}@endif</span>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <div class="space-y-6">
            <section class="panel p-5">
                <h2 class="font-medium">Update status</h2>
                @if ($order->status->allowedTransitions())
                    <form method="post" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-4" data-confirm="Change the status of {{ $order->number }}?">
                        @csrf @method('patch')
                        <div>
                            <label for="status" class="field-label">New status</label>
                            <select id="status" name="status" class="field-input">
                                @foreach ($order->status->allowedTransitions() as $next)
                                    <option value="{{ $next->value }}">{{ $next->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-field name="note" label="Note (optional)" placeholder="e.g. Packed by warehouse" maxlength="255" />
                        <p class="text-[12px] text-muted">Cancelling returns all items to stock. Shipping generates a simulated courier reference.</p>
                        <button class="btn-primary btn-sm w-full">Update status</button>
                    </form>
                @else
                    <p class="mt-3 text-sm text-muted">This order is {{ strtolower($order->status->label()) }} — no further changes are possible.</p>
                @endif
            </section>

            <section class="panel p-5 text-sm">
                <h2 class="font-medium">Customer</h2>
                <p class="mt-3"><a href="{{ route('admin.customers.show', $order->user) }}" class="hover:underline">{{ $order->user->name }}</a><span class="block text-muted">{{ $order->user->email }}</span></p>
                <h2 class="mt-5 font-medium">Ship to</h2>
                <address class="mt-2 leading-relaxed not-italic text-ink-soft">{{ $order->shipping_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>{{ $order->shipping_phone }}</address>
                <h2 class="mt-5 font-medium">Payment</h2>
                <p class="mt-2 text-ink-soft">{{ $order->payment_method->label() }}</p>
                @if ($order->tracking_number)<h2 class="mt-5 font-medium">Courier reference</h2><p class="mt-2 font-mono text-[13px]">{{ $order->tracking_number }}</p>@endif
                @if ($order->notes)<h2 class="mt-5 font-medium">Customer note</h2><p class="mt-2 text-ink-soft">{{ $order->notes }}</p>@endif
            </section>
        </div>
    </div>
</x-layouts.admin>
