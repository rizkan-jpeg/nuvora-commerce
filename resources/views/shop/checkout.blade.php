<x-layouts.shop title="Checkout">
    <div class="container-shop pt-10">
        <h1 class="font-display text-5xl">Checkout</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted">This is a simulated checkout. Use made-up details — no payment is taken and nothing is shipped. Card numbers are never requested.</p>

        <form method="post" action="{{ route('checkout.store') }}" class="mt-10 grid gap-12 lg:grid-cols-[1fr_380px]" novalidate>
            @csrf
            <div class="space-y-10">
                <fieldset>
                    <legend class="text-lg font-medium">Delivery details</legend>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <x-field name="shipping_name" label="Recipient name" :value="$user->name" autocomplete="name" required class="sm:col-span-2" />
                        <x-field name="shipping_phone" label="Phone" type="tel" :value="$user->phone" autocomplete="tel" placeholder="0812-0000-0000" required />
                        <x-field name="shipping_postal_code" label="Postal code" :value="$user->postal_code" inputmode="numeric" maxlength="5" autocomplete="postal-code" required />
                        <x-field name="shipping_address" label="Street address" :value="$user->address_line" autocomplete="street-address" required class="sm:col-span-2" />
                        <x-field name="shipping_city" label="City" :value="$user->city" autocomplete="address-level2" required />
                    </div>
                    <label class="mt-4 flex items-center gap-2 text-sm">
                        <input type="checkbox" name="save_address" value="1" @checked(old('save_address', ! $user->address_line)) class="size-4 accent-ink">
                        Save these details to my profile
                    </label>
                </fieldset>

                <fieldset>
                    <legend class="text-lg font-medium">Payment method</legend>
                    <p class="mt-1 text-[13px] text-muted">All options are simulations. You'll confirm a fake payment on the next page.</p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach ($paymentMethods as $method)
                            <label class="flex cursor-pointer items-center gap-3 rounded-sm border border-line-strong bg-white px-4 py-3 text-sm has-[:checked]:border-ink has-[:checked]:ring-1 has-[:checked]:ring-ink">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'bank_transfer') === $method->value) class="accent-ink">
                                {{ $method->label() }}
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>

                <x-field name="notes" label="Order notes (optional)" type="textarea" rows="3" maxlength="500" />
            </div>

            <aside class="h-fit bg-white p-6 lg:sticky lg:top-24" aria-label="Order summary">
                <h2 class="text-lg font-medium">Your order</h2>
                <ul class="mt-4 divide-y divide-line text-sm">
                    @foreach ($lines as ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal])
                        <li class="flex items-center gap-3 py-3">
                            <x-shop.product-art :product="$product" class="aspect-[4/5] w-12 shrink-0" />
                            <span class="flex-1">{{ $product->name }} <span class="text-muted">× {{ $quantity }}</span></span>
                            <span>{{ \App\Support\Money::format($lineTotal) }}</span>
                        </li>
                    @endforeach
                </ul>
                <x-shop.summary :summary="$summary" class="mt-4 border-t border-line pt-4" />
                <button class="btn-primary mt-6 w-full">Place order</button>
                <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-[13px] text-muted underline underline-offset-4">Back to bag</a>
            </aside>
        </form>
    </div>
</x-layouts.shop>
