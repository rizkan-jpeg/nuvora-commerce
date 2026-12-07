@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — NUVORA Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] font-sans text-ink">
    @php
        $nav = [
            'admin.dashboard' => ['Dashboard', 'admin.dashboard'],
            'admin.orders.index' => ['Orders', 'admin.orders.*'],
            'admin.products.index' => ['Products', 'admin.products.*'],
            'admin.categories.index' => ['Categories', 'admin.categories.*'],
            'admin.inventory.index' => ['Inventory', 'admin.inventory.*'],
            'admin.customers.index' => ['Customers', 'admin.customers.*'],
            'admin.promos.index' => ['Promos', 'admin.promos.*'],
            'admin.reports.index' => ['Reports', 'admin.reports.*'],
        ];
    @endphp
    <div class="lg:grid lg:grid-cols-[232px_1fr]">
        <aside class="border-b border-line bg-ink text-paper lg:border-b-0">
            <div class="lg:sticky lg:top-0">
            <div class="flex h-14 items-center justify-between px-5 lg:h-16">
                <a href="{{ route('admin.dashboard') }}" class="text-[15px] font-semibold tracking-[0.3em]">NUVORA <span class="ml-1 text-[10px] tracking-[0.15em] text-paper/50">ADMIN</span></a>
                <button type="button" class="p-2 lg:hidden" data-toggle="#admin-nav" aria-controls="admin-nav" aria-expanded="false"><span class="sr-only">Menu</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                </button>
            </div>
            <nav id="admin-nav" data-toggle-class="max-lg:hidden" class="flex flex-col gap-0.5 px-3 pb-4 text-sm max-lg:hidden" aria-label="Admin">
                @foreach ($nav as $route => [$label, $pattern])
                    <a href="{{ route($route) }}" @class(['rounded-sm px-3 py-2', 'bg-paper/10 font-medium text-paper' => request()->routeIs($pattern), 'text-paper/65 hover:bg-paper/5 hover:text-paper' => ! request()->routeIs($pattern)]) @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <div class="mt-6 border-t border-paper/10 pt-4">
                    <a href="{{ route('home') }}" class="block rounded-sm px-3 py-2 text-paper/65 hover:text-paper">View store ↗</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="w-full rounded-sm px-3 py-2 text-left text-paper/65 hover:text-paper">Sign out</button></form>
                </div>
            </nav>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="flex h-16 items-center justify-between border-b border-line bg-white px-5 sm:px-8">
                <h1 class="text-lg font-semibold">{{ $title }}</h1>
                <div class="flex items-center gap-3">
                    {{ $actions ?? '' }}
                    <span class="hidden text-[13px] text-muted sm:inline">{{ auth()->user()->name }}</span>
                </div>
            </header>

            @if (session('status'))
                <div data-flash class="mx-5 mt-5 flex items-center gap-3 rounded-sm border border-forest/20 bg-forest-soft px-4 py-3 text-sm text-forest transition-opacity duration-500 sm:mx-8" role="status">
                    {{ session('status') }}<button type="button" data-dismiss class="ml-auto opacity-60 hover:opacity-100" aria-label="Dismiss">×</button>
                </div>
            @endif
            @if ($errors->hasAny(['category', 'status']))
                <div class="mx-5 mt-5 rounded-sm border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger sm:mx-8" role="alert">
                    {{ $errors->first('category') ?: $errors->first('status') }}
                </div>
            @endif

            <main class="min-w-0 overflow-x-clip p-5 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
