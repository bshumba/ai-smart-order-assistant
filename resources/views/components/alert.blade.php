@props(['tone' => 'info', 'title'])

<div {{ $attributes->class('alert alert-'.$tone) }} role="{{ in_array($tone, ['error', 'warning'], true) ? 'alert' : 'status' }}">
    <x-icon :name="match ($tone) { 'success' => 'check', 'warning', 'error' => 'warning', default => 'info' }" />
    <div class="min-w-0">
        <p class="alert-title">{{ $title }}</p>
        @if ($slot->isNotEmpty())
            <div class="alert-content">{{ $slot }}</div>
        @endif
    </div>
</div>
