<x-layouts.admin title="Inventory">
    <form method="get" class="panel mb-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-56 flex-1"><label for="q" class="field-label">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="field-input" placeholder="Name or SKU"></div>
        <label class="flex items-center gap-2 pb-2.5 text-sm"><input type="checkbox" name="low" value="1" @checked($filters['low'] ?? false) class="size-4 accent-ink"> Low stock only ({{ $lowCount }})</label>
        <button class="btn-primary btn-sm">Filter</button>
        <a href="{{ route('admin.inventory.index') }}" class="btn-ghost btn-sm">Reset</a>
    </form>
    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[640px]">
            <thead><tr><th>Product</th><th>Category</th><th class="text-right">Alert at</th><th class="text-right">In stock</th><th class="text-right"></th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><span class="font-medium">{{ $product->name }}</span><span class="block text-[12px] text-muted">{{ $product->sku }}</span></td>
                        <td>{{ $product->category->name }}</td>
                        <td class="text-right tabular-nums text-muted">{{ $product->low_stock_threshold }}</td>
                        <td class="text-right">
                            <span @class(['rounded-sm px-2 py-0.5 text-[13px] font-medium tabular-nums', 'bg-danger-soft text-danger' => $product->stock === 0, 'bg-amber-soft text-amber' => $product->stock > 0 && $product->isLowStock(), 'bg-paper' => ! $product->isLowStock()])>{{ $product->stock }}</span>
                        </td>
                        <td class="text-right"><a href="{{ route('admin.inventory.show', $product) }}" class="btn-ghost btn-sm">Adjust & history</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-muted">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $products->links() }}</div>
</x-layouts.admin>
