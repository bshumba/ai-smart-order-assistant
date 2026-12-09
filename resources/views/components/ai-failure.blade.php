@props(['reason' => 'unavailable', 'retryForm' => null])

@php
    [$title, $message] = match ($reason) {
        'rate_limit' => ['AI request limit reached', 'Wait a moment before trying again.'],
        'timeout' => ['AI extraction timed out', 'Try again after checking your connection.'],
        'invalid_response' => ['AI extraction returned an unreadable response', 'Try again with clear product names, quantities and units.'],
        default => ['AI-assisted ordering is temporarily unavailable', 'Try extracting your order again in a moment.'],
    };
@endphp

<x-alert tone="warning" :title="$title" {{ $attributes }}>
    <p>{{ $message }}</p>
    @if (Route::has('orders.manual'))
        <a class="text-link" href="{{ route('orders.manual') }}">Create your quotation manually</a>
    @endif
    @if ($retryForm)
        <x-button type="submit" variant="secondary" :form="$retryForm" class="mt-2">Retry extraction</x-button>
    @endif
</x-alert>
