@if (session('status') || $errors->hasAny(['cart', 'order', 'category']))
    <div class="container-shop pointer-events-none fixed inset-x-0 top-20 z-40 flex justify-end" aria-live="polite">
        @if (session('status'))
            <div data-flash class="pointer-events-auto flex max-w-md items-start gap-3 rounded-sm border border-forest/20 bg-forest-soft px-4 py-3 text-sm text-forest shadow-sm transition-opacity duration-500" role="status">
                <span>{{ session('status') }}</span>
                <button type="button" data-dismiss class="ml-auto opacity-60 hover:opacity-100" aria-label="Dismiss">×</button>
            </div>
        @endif
        @foreach (['cart', 'order', 'category'] as $bag)
            @error($bag)
                <div data-flash class="pointer-events-auto flex max-w-md items-start gap-3 rounded-sm border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger shadow-sm transition-opacity duration-500" role="alert">
                    <span>{{ $message }}</span>
                    <button type="button" data-dismiss class="ml-auto opacity-60 hover:opacity-100" aria-label="Dismiss">×</button>
                </div>
            @enderror
        @endforeach
    </div>
@endif
