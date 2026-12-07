<x-layouts.shop title="Your bag">
    <div class="container-shop pt-10">
        <h1 class="font-display text-5xl">Your bag</h1>

        @if ($lines->isEmpty())
            <div class="mt-10 border border-dashed border-line-strong px-6 py-20 text-center">
                <p class="font-display text-3xl">Your bag is empty.</p>
                <p class="mt-2 text-sm text-muted">Everything you add will wait here until you check out.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Start shopping</a>
            </div>
        @else
            <div class="mt-8 grid gap-12 lg:grid-cols-[1fr_380px]">
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($lines as ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal])
                        <li class="flex gap-5 py-6">
                            <a href="{{ route('products.show', $product) }}" class="w-24 shrink-0 sm:w-32">
                                <x-shop.product-art :product="$product" class="aspect-[4/5]" />
                            </a>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between gap-4">
                                    <div>
                                        <a href="{{ route('products.show', $product) }}" class="font-medium hover:underline">{{ $product->name }}</a>
                                        <p class="mt-0.5 text-[13px] text-muted">{{ $product->material }} · {{ \App\Support\Money::format($product->price) }} each</p>
                                    </div>
                                    <p class="font-medium">{{ \App\Support\Money::format($lineTotal) }}</p>
                                </div>
                                <div class="mt-auto flex items-center gap-4 pt-4">
                                    <form method="post" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2">
                                        @csrf @method('patch')
                                        <label for="qty-{{ $product->id }}" class="text-[13px] text-muted">Qty</label>
                                        <select id="qty-{{ $product->id }}" name="quantity" class="field-input w-20 py-1.5" data-autosubmit>
                                            @foreach (range(1, max($quantity, min($product->stock, config('shop.max_quantity_per_item')))) as $qty)
                                                <option value="{{ $qty }}" @selected($qty === $quantity)>{{ $qty }}</option>
                                            @endforeach
                                        </select>
                                        <noscript><button class="btn-ghost btn-sm">Update</button></noscript>
                                    </form>
                                    <form method="post" action="{{ route('cart.destroy', $product) }}">
                                        @csrf @method('delete')
                                        <button class="text-[13px] text-muted underline underline-offset-4 hover:text-ink">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <aside class="h-fit bg-white p-6 lg:sticky lg:top-24" aria-label="Order summary">
                    <h2 class="text-lg font-medium">Summary</h2>
                    <x-shop.summary :summary="$summary" class="mt-5" />

                    @if ($summary['promo'])
                        <form method="post" action="{{ route('cart.promo.remove') }}" class="mt-4 text-[13px]">
                            @csrf @method('delete')
                            <span class="text-forest">Code {{ $summary['promo']->code }} applied.</span>
                            <button class="ml-1 underline underline-offset-4">Remove</button>
                        </form>
                    @else
                        <form method="post" action="{{ route('cart.promo.apply') }}" class="mt-5">
                            @csrf
                            <label for="promo" class="field-label">Promo code</label>
                            <div class="flex gap-2">
                                <input id="promo" name="code" value="{{ old('code') }}" class="field-input uppercase" placeholder="e.g. WELCOME10" @error('code') aria-invalid="true" @enderror>
                                <button class="btn-secondary btn-sm">Apply</button>
                            </div>
                            @error('code')<p class="field-error">{{ $message }}</p>@enderror
                            <p class="mt-1.5 text-[12px] text-muted">Demo codes: WELCOME10, NUVORA50</p>
                        </form>
                    @endif

                    @if ($summary['shipping_fee'] > 0 && $summary['free_shipping_gap'] > 0)
                        <p class="mt-5 bg-paper px-3 py-2 text-[13px]">Add {{ \App\Support\Money::format($summary['free_shipping_gap']) }} more for free shipping.</p>
                    @endif

                    <a href="{{ route('checkout.create') }}" class="btn-primary mt-6 w-full">Checkout</a>
                    @guest
                        <p class="mt-3 text-center text-[12px] text-muted">You'll be asked to sign in or create an account.</p>
                    @endguest
                </aside>
            </div>
        @endif
    </div>
</x-layouts.shop>
