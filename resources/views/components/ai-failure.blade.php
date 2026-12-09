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
    <p class="mt-2">Manual ordering does not require an AI connection.</p>
    <div class="mt-2 flex flex-wrap gap-2">
        <x-button :href="route('orders.manual.create', ['source' => 'ai-fallback'])" icon="edit">Continue manually</x-button>
        @if ($retryForm)
            <x-button type="submit" variant="secondary" :form="$retryForm">Retry extraction</x-button>
        @endif
    </div>
</x-alert>
