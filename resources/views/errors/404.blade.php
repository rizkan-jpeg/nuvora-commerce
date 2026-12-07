<x-layouts.shop title="Page not found">
    <div class="container-shop max-w-xl pt-20 text-center">
        <p class="eyebrow">404</p>
        <h1 class="mt-3 font-display text-5xl">We couldn't find that page.</h1>
        <p class="mt-4 text-muted">The product may have been removed, or the link is mistyped.</p>
        <a href="{{ route('shop.index') }}" class="btn-primary mt-8">Browse the shop</a>
    </div>
</x-layouts.shop>
