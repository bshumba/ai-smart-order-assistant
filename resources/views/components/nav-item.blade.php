@props(['label', 'icon', 'href' => null, 'active' => false])

@if ($href)
    <a class="nav-item {{ $active ? 'nav-active' : '' }}" href="{{ $href }}" aria-label="{{ $label }}" @if ($active) aria-current="page" @endif title="{{ $label }}">
        <x-icon :name="$icon" />
        <span class="nav-label">{{ $label }}</span>
    </a>
@else
    <span class="nav-item nav-upcoming" title="{{ $label }} · Coming soon">
        <x-icon :name="$icon" />
        <span class="nav-label">{{ $label }}</span>
        <span class="nav-soon">Soon</span>
    </span>
@endif
