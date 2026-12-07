<x-layouts.shop title="Wishlist">
    <div class="container-shop pt-10">
        <h1 class="font-display text-5xl">Wishlist</h1>
        @if ($products->isEmpty())
            <div class="mt-10 border border-dashed border-line-strong px-6 py-20 text-center">
                <p class="font-display text-3xl">Nothing saved yet.</p>
                <p class="mt-2 text-sm text-muted">Tap the heart on any product to keep it here.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Browse products</a>
            </div>
        @else
            <p class="mt-2 text-sm text-muted">{{ $products->count() }} saved {{ Str::plural('piece', $products->count()) }}</p>
            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-4">
                @foreach ($products as $product)
                    <div>
                        <x-shop.product-card :product="$product" :wishlisted="true" />
                        @if ($product->is_active && $product->isInStock())
                            <form method="post" action="{{ route('cart.store', $product) }}" class="mt-3">
                                @csrf
                                <button class="btn-secondary btn-sm w-full">Add to bag</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.shop>
