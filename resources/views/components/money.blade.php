@props(['amount', 'currency', 'empty' => 'Unavailable'])

@if ($amount === null)
    <span {{ $attributes->class('data-pending') }}>{{ $empty }}</span>
@else
    <span {{ $attributes->class('figure') }}>{{ $currency }} {{ number_format((float) $amount, 2) }}</span>
@endif
