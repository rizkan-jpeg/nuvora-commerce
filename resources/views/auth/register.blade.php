<x-layouts.shop title="Create an account">
    <div class="container-shop pt-14">
        <div class="max-w-md">
            <h1 class="font-display text-5xl">Create an account</h1>
            <p class="mt-3 text-sm text-muted">Demo store: please don't use a real password you use elsewhere.</p>
            <form method="post" action="{{ route('register') }}" class="mt-8 space-y-5">
                @csrf
                <x-field name="name" label="Full name" autocomplete="name" required autofocus />
                <x-field name="email" label="Email" type="email" autocomplete="email" required />
                <x-field name="password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters, with letters and numbers." required />
                <x-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
                <button class="btn-primary w-full">Create account</button>
            </form>
            <p class="mt-6 text-sm">Already have an account? <a href="{{ route('login') }}" class="link">Sign in</a></p>
        </div>
    </div>
</x-layouts.shop>
