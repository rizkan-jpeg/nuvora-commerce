@props(['product'])
<div {{ $attributes->merge(['class' => 'overflow-hidden bg-paper-deep']) }}>
    @if ($product->imageUrl())
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy">
    @else
        {!! \App\Support\ProductArt::svg($product->art_shape, $product->art_tone, $product->name) !!}
    @endif
</div>
