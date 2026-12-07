@props(['title' => null, 'description' => 'NUVORA is a fictional home and living store built as a portfolio project.'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — NUVORA' : 'NUVORA — Objects for slow living' }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-paper">Skip to content</a>

    <div class="bg-ink text-paper">
        <p class="container-shop py-2 text-center text-[12px] tracking-wide">
            Concept store for a portfolio project — products are fictional and no real orders or payments are processed.
        </p>
    </div>

    <header class="sticky top-0 z-30 border-b border-line bg-paper/95 backdrop-blur-sm">
        <div class="container-shop flex h-16 items-center gap-3 sm:gap-6">
            <button type="button" class="-ml-2 p-2 lg:hidden" data-toggle="#mobile-nav" aria-controls="mobile-nav" aria-expanded="false">
                <span class="sr-only">Menu</span>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
            </button>

            <a href="{{ route('home') }}" class="text-[17px] font-semibold tracking-[0.24em] sm:text-[19px] sm:tracking-[0.32em]" aria-label="NUVORA home">NUVORA</a>

            <nav class="hidden items-center gap-6 text-sm lg:flex" aria-label="Main">
                <a href="{{ route('shop.index') }}" @class(['hover:text-ink', 'text-muted' => ! request()->routeIs('shop.index')])>Shop all</a>
                @foreach ($navCategories as $navCategory)
                    <a href="{{ route('shop.category', $navCategory) }}" @class(['hover:text-ink', 'text-muted' => request()->route('category')?->slug !== $navCategory->slug])>{{ $navCategory->name }}</a>
                @endforeach
            </nav>

            <form action="{{ route('shop.index') }}" method="get" role="search" class="ml-auto hidden md:block">
                <label for="site-search" class="sr-only">Search products</label>
                <input id="site-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search" class="w-44 border-b border-line-strong bg-transparent py-1 text-sm placeholder:text-muted focus:w-60 focus:border-ink focus:outline-none transition-[width] duration-200">
            </form>

            <div class="ml-auto flex shrink-0 items-center gap-0.5 text-sm md:ml-0">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-ghost btn-sm hidden sm:inline-flex">Admin</a>
                    @endif
                    <a href="{{ route('wishlist.index') }}" class="btn-ghost btn-sm" aria-label="Wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/></svg>
                    </a>
                    <a href="{{ route('account.orders.index') }}" class="btn-ghost btn-sm hidden sm:inline-flex">Account</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost btn-sm">Sign in</a>
                @endauth
                <a href="{{ route('cart.index') }}" class="btn-ghost btn-sm" aria-label="Bag, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}">
                    Bag <span class="inline-flex min-w-5 justify-center rounded-sm bg-ink px-1 text-[11px] leading-5 text-paper">{{ $cartCount }}</span>
                </a>
            </div>
        </div>

        <div id="mobile-nav" hidden class="border-t border-line lg:hidden">
            <nav class="container-shop flex flex-col py-3 text-[15px]" aria-label="Mobile">
                <form action="{{ route('shop.index') }}" method="get" role="search" class="mb-2">
                    <label for="mobile-search" class="sr-only">Search products</label>
                    <input id="mobile-search" name="q" type="search" placeholder="Search products" class="field-input">
                </form>
                <a href="{{ route('shop.index') }}" class="py-2">Shop all</a>
                @foreach ($navCategories as $navCategory)
                    <a href="{{ route('shop.category', $navCategory) }}" class="py-2">{{ $navCategory->name }}</a>
                @endforeach
                <a href="{{ route('track.create') }}" class="py-2">Track an order</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="py-2">Admin dashboard</a>
                    @endif
                    <a href="{{ route('account.orders.index') }}" class="py-2">My orders</a>
                    <a href="{{ route('account.profile.edit') }}" class="py-2">Profile</a>
                @endauth
            </nav>
        </div>
    </header>

    <x-shop.flash />

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-24 border-t border-line">
        <div class="container-shop grid gap-10 py-14 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-[17px] font-semibold tracking-[0.32em]">NUVORA</p>
                <p class="mt-3 max-w-xs text-muted">Objects for slow living. A fictional brand created for an independent portfolio project.</p>
            </div>
            <div>
                <p class="eyebrow mb-3">Shop</p>
                <ul class="space-y-2">
                    <li><a class="hover:underline" href="{{ route('shop.index') }}">All products</a></li>
                    <li><a class="hover:underline" href="{{ route('shop.index', ['sort' => 'newest']) }}">New arrivals</a></li>
                    <li><a class="hover:underline" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                </ul>
            </div>
            <div>
                <p class="eyebrow mb-3">Help</p>
                <ul class="space-y-2">
                    <li><a class="hover:underline" href="{{ route('track.create') }}">Track an order</a></li>
                    <li><a class="hover:underline" href="{{ route('about') }}">About this project</a></li>
                </ul>
            </div>
            <div>
                <p class="eyebrow mb-3">Demo notice</p>
                <p class="text-muted">Payments, shipping and tracking are simulated. Do not enter real personal or payment information.</p>
            </div>
        </div>
        <div class="border-t border-line">
            <p class="container-shop py-5 text-[12px] text-muted">© {{ date('Y') }} NUVORA concept · Built by Rizkan Aziz as a portfolio project.</p>
        </div>
    </footer>
</body>
</html>
