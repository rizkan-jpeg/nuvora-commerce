@props(['label', 'value', 'note' => null, 'href' => null])
<div class="panel p-5">
    <p class="text-[12px] font-medium tracking-wide text-muted uppercase">{{ $label }}</p>
    <p class="mt-2 text-2xl font-semibold tabular-nums">{{ $value }}</p>
    @if ($note)
        <p class="mt-1 text-[13px] text-muted">
            @if ($href)<a href="{{ $href }}" class="hover:text-ink hover:underline">{{ $note }}</a>@else{{ $note }}@endif
        </p>
    @endif
</div>
