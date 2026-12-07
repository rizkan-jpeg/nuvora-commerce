@props(['summary'])
@php($fmt = fn ($v) => \App\Support\Money::format($v))
<dl {{ $attributes->merge(['class' => 'space-y-2.5 text-sm']) }}>
    <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd>{{ $fmt($summary['subtotal']) }}</dd></div>
    @if ($summary['discount'] > 0)
        <div class="flex justify-between text-forest"><dt>Discount{{ isset($summary['promo']) && $summary['promo'] ? ' ('.$summary['promo']->code.')' : '' }}</dt><dd>− {{ $fmt($summary['discount']) }}</dd></div>
    @endif
    <div class="flex justify-between"><dt class="text-muted">Shipping</dt><dd>{{ $summary['shipping_fee'] ? $fmt($summary['shipping_fee']) : 'Free' }}</dd></div>
    <div class="flex justify-between border-t border-line pt-3 text-base font-medium"><dt>Total</dt><dd>{{ $fmt($summary['total']) }}</dd></div>
</dl>
