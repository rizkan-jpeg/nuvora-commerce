<x-layouts.admin title="Categories">
    <x-slot:actions><a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm">New category</a></x-slot:actions>
    <div class="panel overflow-x-auto">
        <table class="table-admin min-w-[600px]">
            <thead><tr><th>Order</th><th>Name</th><th>Description</th><th class="text-right">Products</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td class="tabular-nums text-muted">{{ $category->sort_order }}</td>
                        <td><span class="font-medium">{{ $category->name }}</span><span class="block text-[12px] text-muted">/{{ $category->slug }}</span></td>
                        <td class="text-muted">{{ $category->description }}</td>
                        <td class="text-right tabular-nums">{{ $category->products_count }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn-ghost btn-sm">Edit</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" class="inline" data-confirm="Delete {{ $category->name }}?">
                                @csrf @method('delete')
                                <button class="btn-ghost btn-sm text-danger" @disabled($category->products_count > 0) title="{{ $category->products_count ? 'Move its products first' : '' }}">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
