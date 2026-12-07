@props(['product', 'size' => 'sm'])
<p {{ $attributes->merge(['class' => $size === 'lg' ? 'text-xl' : 'text-sm']) }}>
    @if ($product->isOnSale())
        <span class="text-clay">{{ \App\Support\Money::format($product->price) }}</span>
        <s class="ml-1.5 text-muted">{{ \App\Support\Money::format($product->compare_at_price) }}</s>
    @else
        <span>{{ \App\Support\Money::format($product->price) }}</span>
    @endif
</p>
