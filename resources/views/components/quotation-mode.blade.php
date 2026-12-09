@props(['manual' => false])

<nav class="mode-selector" aria-label="Quotation entry mode">
    <a class="mode-option {{ $manual ? '' : 'mode-current' }}" href="{{ route('orders.create') }}" @unless ($manual) aria-current="page" @endunless>
        <x-icon name="spark" /> AI-assisted
    </a>
    <a class="mode-option {{ $manual ? 'mode-current' : '' }}" href="{{ route('orders.manual.create') }}" @if ($manual) aria-current="page" @endif>
        <x-icon name="edit" /> Manual entry
    </a>
</nav>
