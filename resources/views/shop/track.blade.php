<x-layouts.shop title="Track an order">
    <div class="container-shop grid gap-12 pt-10 lg:grid-cols-2">
        <div>
            <h1 class="font-display text-5xl">Track an order</h1>
            <p class="mt-3 max-w-md text-sm text-muted">Enter your order number and the email you used. Tracking in this demo is simulated — statuses change when the store admin updates them.</p>
            <form method="post" action="{{ route('track.store') }}" class="mt-8 max-w-md space-y-5">
                @csrf
                <x-field name="number" label="Order number" :value="request('number')" placeholder="NV-261208-ABCDE" required />
                <x-field name="email" label="Email" type="email" :value="request('email')" required />
                <button class="btn-primary">Track</button>
            </form>
        </div>
        @if ($order)
            <section class="bg-white p-8" aria-labelledby="track-result">
                <p class="eyebrow">Order</p>
                <h2 id="track-result" class="mt-1 text-2xl font-medium">{{ $order->number }}</h2>
                <div class="mt-2 flex items-center gap-3 text-sm">
                    <x-status-badge :status="$order->status" />
                    @if ($order->tracking_number)<span class="text-muted">Courier ref. {{ $order->tracking_number }}</span>@endif
                </div>
                <x-shop.tracking :order="$order" class="mt-8" />
            </section>
        @endif
    </div>
</x-layouts.shop>
