<x-layouts.shop title="Sign in">
    <div class="container-shop grid gap-16 pt-14 lg:grid-cols-2">
        <div class="max-w-md">
            <h1 class="font-display text-5xl">Sign in</h1>
            <p class="mt-3 text-sm text-muted">Use your NUVORA account to check out, save a wishlist and follow your orders.</p>
            <form method="post" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <x-field name="email" label="Email" type="email" autocomplete="email" required autofocus />
                <x-field name="password" label="Password" type="password" autocomplete="current-password" required />
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-ink"> Keep me signed in</label>
                <button class="btn-primary w-full">Sign in</button>
            </form>
            <p class="mt-6 text-sm">New here? <a href="{{ route('register') }}" class="link">Create an account</a></p>
        </div>
        <aside class="h-fit border border-line bg-white p-8 text-sm">
            <p class="eyebrow">Demo accounts</p>
            <p class="mt-3 text-muted">This is a portfolio demo with synthetic data. You can use these accounts:</p>
            <dl class="mt-5 space-y-4">
                <div><dt class="font-medium">Customer</dt><dd class="mt-1 font-mono text-[13px]">customer@nuvora.test · NuvoraDemo2026</dd></div>
                <div><dt class="font-medium">Store admin</dt><dd class="mt-1 font-mono text-[13px]">admin@nuvora.test · NuvoraAdmin2026</dd></div>
            </dl>
        </aside>
    </div>
</x-layouts.shop>
