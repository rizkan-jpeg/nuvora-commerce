<x-layouts.shop :title="$product->name" :description="$product->summary">
    <div class="container-shop pt-8">
        <nav aria-label="Breadcrumb" class="text-[13px] text-muted">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a> /
            <a href="{{ route('shop.category', $product->category) }}" class="hover:text-ink">{{ $product->category->name }}</a> /
            <span class="text-ink">{{ $product->name }}</span>
        </nav>
    </div>

    <div class="container-shop mt-6 grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <x-shop.product-art :product="$product" class="aspect-[4/5] w-full" />
        </div>

        <div class="lg:col-span-5 lg:pt-4">
            <div class="lg:sticky lg:top-24">
                <p class="eyebrow">{{ $product->category->name }}</p>
                <h1 class="mt-3 font-display text-5xl leading-none">{{ $product->name }}</h1>
                <x-shop.price :product="$product" size="lg" class="mt-5" />
                <p class="mt-5 text-[15px] leading-relaxed text-ink-soft">{{ $product->summary }}</p>

                <p class="mt-6 text-sm">
                    @if (! $product->isInStock())
                        <span class="text-danger">Sold out</span> — check back soon.
                    @elseif ($product->isLowStock())
                        <span class="text-amber">Only {{ $product->stock }} left in stock</span>
                    @else
                        <span class="text-forest">In stock</span>, ships in 2–3 working days (simulated).
                    @endif
                </p>

                @if ($product->isInStock())
                    <form method="post" action="{{ route('cart.store', $product) }}" class="mt-6 flex gap-3">
                        @csrf
                        <label for="quantity" class="sr-only">Quantity</label>
                        <select id="quantity" name="quantity" class="field-input w-24">
                            @foreach (range(1, min($product->stock, config('shop.max_quantity_per_item'))) as $qty)
                                <option value="{{ $qty }}">{{ $qty }}</option>
                            @endforeach
                        </select>
                        <button class="btn-primary flex-1">Add to bag</button>
                    </form>
                @endif

                @auth
                    <form method="post" action="{{ route('wishlist.toggle', $product) }}" class="mt-3">
                        @csrf
                        <button class="btn-ghost btn-sm -ml-3" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/></svg>
                            {{ $inWishlist ? 'Saved to wishlist' : 'Save to wishlist' }}
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-sm text-muted"><a class="link text-ink" href="{{ route('login') }}">Sign in</a> to save this to your wishlist.</p>
                @endauth

                <dl class="mt-10 divide-y divide-line border-y border-line text-sm">
                    @foreach (['Material' => $product->material, 'Size' => $product->dimensions, 'Colour' => $product->color, 'SKU' => $product->sku] as $label => $value)
                        @if ($value)
                            <div class="flex justify-between gap-6 py-3"><dt class="text-muted">{{ $label }}</dt><dd class="text-right">{{ $value }}</dd></div>
                        @endif
                    @endforeach
                </dl>

                <div class="mt-8 space-y-4 text-[15px] leading-relaxed text-ink-soft">
                    @foreach (preg_split("/\n\s*\n/", $product->description) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="container-shop mt-24" aria-labelledby="related-heading">
            <h2 id="related-heading" class="mb-8 font-display text-4xl">More from {{ $product->category->name }}</h2>
            <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-4">
                @foreach ($related as $item)
                    <x-shop.product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.shop>
