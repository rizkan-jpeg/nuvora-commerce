@props(['status'])
@php
    $classes = match ($status) {
        \App\Enums\OrderStatus::PendingPayment => 'bg-amber-soft text-amber',
        \App\Enums\OrderStatus::Paid, \App\Enums\OrderStatus::Processing => 'bg-paper-deep text-ink',
        \App\Enums\OrderStatus::Shipped => 'bg-[#e3e8f0] text-[#2c4466]',
        \App\Enums\OrderStatus::Delivered => 'bg-forest-soft text-forest',
        \App\Enums\OrderStatus::Cancelled => 'bg-danger-soft text-danger',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-sm px-2 py-0.5 text-[12px] font-medium whitespace-nowrap $classes"]) }}>{{ $status->label() }}</span>
