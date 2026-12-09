@props(['title', 'description', 'icon' => 'document'])

<div {{ $attributes->class('surface empty-state') }}>
    <span class="icon-tile"><x-icon :name="$icon" /></span>
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @endif
</div>
