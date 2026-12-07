<x-layouts.admin :title="$category->exists ? 'Edit '.$category->name : 'New category'">
    <form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="panel max-w-xl space-y-5 p-5" novalidate>
        @csrf
        @if ($category->exists) @method('put') @endif
        <x-field name="name" label="Name" :value="$category->name" required maxlength="80" />
        <x-field name="slug" label="URL slug" :value="$category->slug" hint="Leave empty to generate from the name." />
        <x-field name="description" label="Description" :value="$category->description" maxlength="255" />
        <x-field name="sort_order" label="Menu position" type="number" min="0" :value="$category->sort_order ?? 0" required />
        <div class="flex gap-3"><button class="btn-primary">{{ $category->exists ? 'Save changes' : 'Create category' }}</button><a href="{{ route('admin.categories.index') }}" class="btn-ghost">Cancel</a></div>
    </form>
</x-layouts.admin>
