<x-layouts.shop title="Not allowed">
    <div class="container-shop max-w-xl pt-20 text-center">
        <p class="eyebrow">403</p>
        <h1 class="mt-3 font-display text-5xl">You don't have access to this page.</h1>
        <p class="mt-4 text-muted">{{ $exception->getMessage() ?: 'Sign in with an account that has permission.' }}</p>
        <a href="{{ route('home') }}" class="btn-primary mt-8">Back to the shop</a>
    </div>
</x-layouts.shop>
