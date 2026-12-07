@props(['product', 'wishlisted' => false])
<article class="group relative">
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="relative">
            <x-shop.product-art :product="$product" class="aspect-[4/5] transition-transform duration-500 group-hover:scale-[1.01]" />
            <div class="absolute top-3 left-3 flex gap-1.5">
                @if (! $product->isInStock())
                    <span class="rounded-sm bg-white px-2 py-1 text-[11px] font-medium">Sold out</span>
                @elseif ($product->isOnSale())
                    <span class="rounded-sm bg-clay px-2 py-1 text-[11px] font-medium text-white">Sale</span>
                @elseif ($product->isLowStock())
                    <span class="rounded-sm bg-white px-2 py-1 text-[11px] font-medium">Only {{ $product->stock }} left</span>
                @endif
            </div>
        </div>
        <div class="mt-3 flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-3">
            <div>
                <h3 class="text-[15px] font-medium">{{ $product->name }}</h3>
                <p class="mt-0.5 text-[13px] text-muted">{{ $product->material }}</p>
            </div>
            <x-shop.price :product="$product" class="shrink-0 sm:text-right" />
        </div>
    </a>
    @auth
        <form method="post" action="{{ route('wishlist.toggle', $product) }}" class="absolute top-2 right-2">
            @csrf
            <button class="rounded-sm bg-white/90 p-2 hover:bg-white" aria-label="{{ $wishlisted ? 'Remove '.$product->name.' from wishlist' : 'Save '.$product->name.' to wishlist' }}" aria-pressed="{{ $wishlisted ? 'true' : 'false' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $wishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/></svg>
            </button>
        </form>
    @endauth
</article>
