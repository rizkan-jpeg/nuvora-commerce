@props(['order'])
@php
    $reached = $order->statusHistory->pluck('created_at', 'status.value');
    $cancelled = $order->status === \App\Enums\OrderStatus::Cancelled;
@endphp
<ol {{ $attributes->merge(['class' => 'relative space-y-6 border-l border-line-strong pl-6']) }}>
    @foreach (\App\Enums\OrderStatus::trackingSteps() as $step)
        @php($at = $reached[$step->value] ?? null)
        @continue($cancelled && ! $at)
        <li class="relative">
            <span @class(['absolute top-1 -left-[31px] size-3 rounded-full border-2', 'border-ink bg-ink' => $at, 'border-line-strong bg-paper' => ! $at]) aria-hidden="true"></span>
            <p @class(['text-sm font-medium', 'text-muted' => ! $at])>{{ $step->label() }}</p>
            <p class="text-[13px] text-muted">{{ $at ? $at->format('j M Y, H:i') : 'Pending' }}</p>
        </li>
    @endforeach
    @if ($cancelled)
        <li class="relative">
            <span class="absolute top-1 -left-[31px] size-3 rounded-full border-2 border-danger bg-danger" aria-hidden="true"></span>
            <p class="text-sm font-medium text-danger">Cancelled</p>
            <p class="text-[13px] text-muted">{{ ($reached['cancelled'] ?? null)?->format('j M Y, H:i') }}</p>
        </li>
    @endif
</ol>
