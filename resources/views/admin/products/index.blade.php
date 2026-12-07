<x-layouts.admin title="Products">
    <x-slot:actions><a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm">New product</a></x-slot:actions>

    <form method="get" class="panel mb-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-56 flex-1"><label for="q" class="field-label">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="field-input" placeholder="Name, SKU or material"></div>
        <div><label for="category" class="field-label">Category</label>
            <select id="category" name="category" class="field-input"><option value="">All</option>
                @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected(($filters['category'] ?? null) === $c->slug)>{{ $c->name }}</option>@endforeach
            </select></div>
        <div><label for="status" class="field-label">Status</label>
            <select id="status" name="status" class="field-input"><option value="">All</option>
                @foreach (['active' => 'Visible', 'inactive' => 'Hidden', 'low' => 'Low stock'] as $v => $l)<option value="{{ $v }}" @selected(($filters['status'] ?? null) === $v)>{{ $l }}</option>@endforeach
            </select></div>
        <button class="btn-primary btn-sm">Filter</button>
        <a href="{{ route('admin.products.index') }}" class="btn-ghost btn-sm">Reset</a>
    </form>

    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[820px]">
            <thead><tr><th class="w-14"></th><th>Product</th><th>Category</th><th class="text-right">Price</th><th class="text-right">Stock</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><x-shop.product-art :product="$product" class="aspect-[4/5] w-10" /></td>
                        <td><a href="{{ route('admin.products.edit', $product) }}" class="font-medium hover:underline">{{ $product->name }}</a><span class="block text-[12px] text-muted">{{ $product->sku }}</span></td>
                        <td>{{ $product->category->name }}</td>
                        <td class="text-right tabular-nums">{{ \App\Support\Money::format($product->price) }}</td>
                        <td class="text-right tabular-nums"><a href="{{ route('admin.inventory.show', $product) }}" @class(['hover:underline', 'font-medium text-danger' => $product->stock === 0, 'font-medium text-amber' => $product->stock > 0 && $product->isLowStock()])>{{ $product->stock }}</a></td>
                        <td>
                            @if ($product->is_active)<span class="text-[13px] text-forest">Visible</span>@else<span class="text-[13px] text-muted">Hidden</span>@endif
                            @if ($product->is_featured)<span class="ml-1 text-[12px] text-muted">· Featured</span>@endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-ghost btn-sm">Edit</a>
                            <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="inline" data-confirm="Delete {{ $product->name }}? Products with orders are hidden instead.">
                                @csrf @method('delete')
                                <button class="btn-ghost btn-sm text-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-muted">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $products->links() }}</div>
</x-layouts.admin>
