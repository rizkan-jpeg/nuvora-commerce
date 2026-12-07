<x-layouts.admin :title="$promo->exists ? 'Edit '.$promo->code : 'New promo'">
    <form method="post" action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}" class="panel max-w-2xl space-y-5 p-5" novalidate>
        @csrf
        @if ($promo->exists) @method('put') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="code" label="Code" :value="$promo->code" required maxlength="30" class="uppercase" hint="Letters and numbers only." />
            <div>
                <label for="type" class="field-label">Type</label>
                <select id="type" name="type" class="field-input">
                    @foreach (\App\Enums\PromoType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $promo->type?->value) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <x-field name="value" label="Value" type="number" min="1" :value="$promo->value" required hint="Percent (1–90) or Rupiah amount." />
            <x-field name="max_discount" label="Maximum discount (Rp)" type="number" min="0" :value="$promo->max_discount" hint="Optional cap for percentage codes." />
            <x-field name="min_subtotal" label="Minimum subtotal (Rp)" type="number" min="0" :value="$promo->min_subtotal" required />
            <x-field name="usage_limit" label="Usage limit" type="number" min="1" :value="$promo->usage_limit" hint="Leave empty for unlimited." />
            <x-field name="starts_at" label="Starts" type="datetime-local" :value="$promo->starts_at?->format('Y-m-d\TH:i')" />
            <x-field name="ends_at" label="Ends" type="datetime-local" :value="$promo->ends_at?->format('Y-m-d\TH:i')" />
        </div>
        <x-field name="description" label="Description" :value="$promo->description" maxlength="160" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active)) class="size-4 accent-ink"> Active</label>
        @if ($promo->exists)<p class="text-[13px] text-muted">Used {{ $promo->used_count }} times.</p>@endif
        <div class="flex gap-3"><button class="btn-primary">{{ $promo->exists ? 'Save changes' : 'Create promo' }}</button><a href="{{ route('admin.promos.index') }}" class="btn-ghost">Cancel</a></div>
    </form>
</x-layouts.admin>
