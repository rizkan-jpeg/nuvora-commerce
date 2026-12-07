<x-layouts.admin :title="'Inventory · '.$product->name">
    <a href="{{ route('admin.inventory.index') }}" class="text-sm text-muted hover:text-ink">← Inventory</a>
    <div class="mt-4 grid gap-6 xl:grid-cols-3">
        <section class="panel p-5">
            <p class="text-[12px] font-medium tracking-wide text-muted uppercase">Current stock</p>
            <p class="mt-1 text-4xl font-semibold tabular-nums">{{ $product->stock }}</p>
            <p class="text-[13px] text-muted">Alert at {{ $product->low_stock_threshold }} · {{ $product->sku }}</p>

            <form method="post" action="{{ route('admin.inventory.store', $product) }}" class="mt-6 space-y-4 border-t border-line pt-5" novalidate>
                @csrf
                <h2 class="font-medium">Record a change</h2>
                <div>
                    <label for="reason" class="field-label">Reason</label>
                    <select id="reason" name="reason" class="field-input">
                        <option value="restock" @selected(old('reason') === 'restock')>Restock (add)</option>
                        <option value="adjustment" @selected(old('reason') === 'adjustment')>Manual adjustment (+/−)</option>
                    </select>
                </div>
                <x-field name="change" label="Quantity change" type="number" placeholder="e.g. 10 or -2" required hint="Use a negative number to remove stock (damage, count correction)." />
                <x-field name="note" label="Note" maxlength="255" placeholder="e.g. Supplier delivery #42" />
                <button class="btn-primary btn-sm w-full">Save change</button>
            </form>
        </section>

        <section class="panel overflow-hidden xl:col-span-2">
            <h2 class="px-5 py-4 font-medium">Stock history</h2>
            <div class="overflow-x-auto">
                <table class="table-admin min-w-[620px]">
                    <thead><tr><th>When</th><th>Reason</th><th class="text-right">Change</th><th class="text-right">After</th><th>Reference / note</th></tr></thead>
                    <tbody>
                        @foreach ($movements as $m)
                            <tr>
                                <td class="whitespace-nowrap text-[13px]">{{ $m->created_at->format('j M Y, H:i') }}</td>
                                <td>{{ \App\Models\InventoryMovement::REASONS[$m->reason] ?? $m->reason }}@if ($m->user)<span class="block text-[12px] text-muted">{{ $m->user->name }}</span>@endif</td>
                                <td @class(['text-right tabular-nums font-medium', 'text-forest' => $m->change > 0, 'text-danger' => $m->change < 0])>{{ $m->change > 0 ? '+' : '' }}{{ $m->change }}</td>
                                <td class="text-right tabular-nums">{{ $m->stock_after }}</td>
                                <td class="text-[13px] text-muted">
                                    @if ($m->reference && str_starts_with($m->reference, 'NV-'))<a href="{{ route('admin.orders.show', $m->reference) }}" class="hover:underline">{{ $m->reference }}</a>@else{{ $m->reference }}@endif
                                    {{ $m->note }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $movements->links() }}</div>
        </section>
    </div>
</x-layouts.admin>
