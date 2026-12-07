<nav {{ $attributes->merge(["class" => "flex gap-6 border-b border-line text-sm"]) }} aria-label="Account">
    @foreach (['account.orders.index' => 'Orders', 'wishlist.index' => 'Wishlist', 'account.profile.edit' => 'Profile'] as $route => $label)
        <a href="{{ route($route) }}" @class(['-mb-px border-b-2 pb-3', 'border-ink font-medium' => request()->routeIs(str_replace('.index', '.*', $route)), 'border-transparent text-muted hover:text-ink' => ! request()->routeIs(str_replace('.index', '.*', $route))])>{{ $label }}</a>
    @endforeach
    <form method="post" action="{{ route('logout') }}" class="ml-auto">
        @csrf
        <button class="pb-3 text-muted hover:text-ink">Sign out</button>
    </form>
</nav>
