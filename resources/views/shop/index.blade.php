@php
    $title = $currentCategory?->name ?? (filled($filters['q'] ?? null) ? 'Search: '.$filters['q'] : 'Shop all');
    $activeFilters = collect($filters)->except(['category', 'sort'])->filter(fn ($v) => filled($v));
@endphp
<x-layouts.shop :title="$title">
    <div class="container-shop pt-10">
        <nav aria-label="Breadcrumb" class="text-[13px] text-muted">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a> /
            @if ($currentCategory)
                <a href="{{ route('shop.index') }}" class="hover:text-ink">Shop</a> / <span class="text-ink">{{ $currentCategory->name }}</span>
            @else
                <span class="text-ink">Shop</span>
            @endif
        </nav>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div>
                <h1 class="font-display text-5xl">{{ $title }}</h1>
                @if ($currentCategory?->description)
                    <p class="mt-2 text-muted">{{ $currentCategory->description }}</p>
                @endif
            </div>
            <p class="text-sm text-muted">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
        </div>
    </div>

    <div class="container-shop grid gap-10 pt-8 lg:grid-cols-[220px_1fr]">
        {{-- Filters: a plain GET form so results are linkable and work without JS --}}
        <aside>
            <button type="button" class="btn-secondary btn-sm w-full lg:hidden" data-toggle="#filters" aria-controls="filters" aria-expanded="false">Filter & sort</button>
            <form id="filters" method="get" action="{{ $currentCategory ? route('shop.category', $currentCategory) : route('shop.index') }}" class="mt-4 space-y-7 text-sm max-lg:hidden lg:mt-0 lg:block" data-toggle-class="max-lg:hidden">
                <div>
                    <label for="filter-q" class="eyebrow mb-2 block">Search</label>
                    <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="field-input" placeholder="Name, material, SKU">
                </div>

                @unless ($currentCategory)
                    <fieldset>
                        <legend class="eyebrow mb-2">Category</legend>
                        <ul class="space-y-1.5">
                            @foreach ($categories as $category)
                                <li><a href="{{ route('shop.category', array_merge(['category' => $category], request()->except('page'))) }}" class="hover:underline">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </fieldset>
                @endunless

                <fieldset>
                    <legend class="eyebrow mb-2">Price (Rp)</legend>
                    <div class="flex items-center gap-2">
                        <label class="sr-only" for="filter-min">Minimum price</label>
                        <input id="filter-min" type="number" name="min" min="0" step="10000" value="{{ $filters['min'] ?? '' }}" placeholder="Min" class="field-input">
                        <span class="text-muted">–</span>
                        <label class="sr-only" for="filter-max">Maximum price</label>
                        <input id="filter-max" type="number" name="max" min="0" step="10000" value="{{ $filters['max'] ?? '' }}" placeholder="Max" class="field-input">
                    </div>
                </fieldset>

                <div>
                    <label for="filter-material" class="eyebrow mb-2 block">Material</label>
                    <select id="filter-material" name="material" class="field-input">
                        <option value="">Any material</option>
                        @foreach ($materials as $material)
                            <option value="{{ $material }}" @selected(($filters['material'] ?? null) === $material)>{{ $material }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'] ?? false) class="size-4 accent-ink">
                    In stock only
                </label>

                <div>
                    <label for="filter-sort" class="eyebrow mb-2 block">Sort by</label>
                    <select id="filter-sort" name="sort" class="field-input">
                        @foreach (\App\Models\Product::SORTS as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'featured') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button class="btn-primary btn-sm flex-1">Apply</button>
                    <a href="{{ $currentCategory ? route('shop.category', $currentCategory) : route('shop.index') }}" class="btn-ghost btn-sm">Reset</a>
                </div>
            </form>
        </aside>

        <section aria-label="Products">
            @if ($activeFilters->isNotEmpty())
                <p class="mb-6 text-sm text-muted">
                    Filtered by
                    @foreach ($activeFilters as $key => $value)
                        <span class="ml-1 rounded-sm bg-paper-deep px-2 py-1 text-ink">{{ match ($key) { 'min' => 'from '.\App\Support\Money::format((int) $value), 'max' => 'up to '.\App\Support\Money::format((int) $value), 'in_stock' => 'in stock', default => $value } }}</span>
                    @endforeach
                </p>
            @endif

            @if ($products->isEmpty())
                <div class="border border-dashed border-line-strong px-6 py-20 text-center">
                    <p class="font-display text-3xl">Nothing matches those filters.</p>
                    <p class="mt-2 text-sm text-muted">Try a wider price range or a different material.</p>
                    <a href="{{ route('shop.index') }}" class="btn-secondary btn-sm mt-6">Clear all filters</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3">
                    @foreach ($products as $product)
                        <x-shop.product-card :product="$product" :wishlisted="in_array($product->id, $wishlistIds)" />
                    @endforeach
                </div>
                <div class="mt-14">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
</x-layouts.shop>
