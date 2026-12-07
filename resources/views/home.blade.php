<x-layouts.shop>
    {{-- Intro: product-led, not a generic full-bleed hero --}}
    <section class="container-shop grid gap-10 pt-10 pb-16 lg:grid-cols-12 lg:items-end lg:pt-16">
        <div class="lg:col-span-5 lg:pb-6">
            <p class="eyebrow">Home & living · Collection 01</p>
            <h1 class="mt-4 font-display text-[52px] leading-[0.95] tracking-tight sm:text-[72px]">Objects for<br><em>slow living.</em></h1>
            <p class="mt-6 max-w-md text-[15px] leading-relaxed text-muted">
                Furniture, lighting, textiles and stoneware in teak, linen and clay. Made in small batches and meant to be used every day.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="btn-primary">Shop the collection</a>
                <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="btn-secondary">New arrivals</a>
            </div>
        </div>
        <div class="grid grid-cols-6 gap-3 lg:col-span-7">
            @foreach ($featured->take(3) as $i => $product)
                <a href="{{ route('products.show', $product) }}" @class([
                    'group relative block',
                    'col-span-4 row-span-2' => $i === 0,
                    'col-span-2' => $i > 0,
                ])>
                    <x-shop.product-art :product="$product" @class(['aspect-[4/5] h-full']) />
                    <span class="absolute bottom-3 left-3 bg-paper/95 px-2.5 py-1.5 text-[12px] font-medium opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100">{{ $product->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Categories as an index, not a row of cards --}}
    <section class="border-y border-line" aria-labelledby="cat-heading">
        <div class="container-shop">
            <h2 id="cat-heading" class="sr-only">Shop by category</h2>
            <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($categories as $category)
                    <li class="border-line odd:border-r sm:border-r sm:[&:nth-child(3n)]:border-r-0 lg:[&:nth-child(3n)]:border-r lg:last:border-r-0">
                        <a href="{{ route('shop.category', $category) }}" class="group flex items-baseline justify-between px-1 py-6 sm:px-5">
                            <span class="font-display text-2xl group-hover:italic">{{ $category->name }}</span>
                            <span class="text-[12px] text-muted">{{ $category->products_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="container-shop py-20" aria-labelledby="featured-heading">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <p class="eyebrow">Selected pieces</p>
                <h2 id="featured-heading" class="mt-2 font-display text-4xl">The everyday edit</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="link text-sm">View all</a>
        </div>
        <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-4">
            @foreach ($featured as $product)
                <x-shop.product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="bg-ink text-paper">
        <div class="container-shop grid gap-10 py-20 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.18em] text-paper/60 uppercase">Materials</p>
                <h2 class="mt-3 font-display text-4xl leading-tight sm:text-5xl">Teak, linen and clay.<br><em class="text-paper/70">Nothing that needs explaining.</em></h2>
            </div>
            <dl class="grid gap-8 sm:grid-cols-3">
                <div><dt class="font-medium">Solid wood</dt><dd class="mt-2 text-sm text-paper/70">Tables and seating in teak, oak and ash, finished with natural oil.</dd></div>
                <div><dt class="font-medium">Natural fibres</dt><dd class="mt-2 text-sm text-paper/70">Stonewashed linen, wool and cotton that soften with use.</dd></div>
                <div><dt class="font-medium">Stoneware</dt><dd class="mt-2 text-sm text-paper/70">Hand-thrown pieces, so each glaze is slightly different.</dd></div>
            </dl>
        </div>
    </section>

    <section class="container-shop py-20" aria-labelledby="new-heading">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <p class="eyebrow">Just in</p>
                <h2 id="new-heading" class="mt-2 font-display text-4xl">New arrivals</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="link text-sm">Shop new</a>
        </div>
        <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-4">
            @foreach ($newArrivals as $product)
                <x-shop.product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="container-shop">
        <ul class="grid gap-6 border-t border-line pt-10 text-sm sm:grid-cols-3">
            <li><p class="font-medium">Free shipping over {{ \App\Support\Money::format(config('shop.free_shipping_threshold')) }}</p><p class="mt-1 text-muted">Flat {{ \App\Support\Money::format(config('shop.shipping_fee')) }} below that. Simulated.</p></li>
            <li><p class="font-medium">Track every order</p><p class="mt-1 text-muted">Follow each step from payment to delivery.</p></li>
            <li><p class="font-medium">Pay how you like</p><p class="mt-1 text-muted">Bank transfer, e-wallet or cash on delivery — all simulated in this demo.</p></li>
        </ul>
    </section>
</x-layouts.shop>
