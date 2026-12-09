@props(['status' => null, 'active' => null])

@php
    use App\Enums\QuotationStatus;

    [$label, $tone] = match ($status) {
        QuotationStatus::Draft => ['Draft', 'neutral'],
        QuotationStatus::NeedsReview => ['Needs Review', 'warning'],
        default => $active ? ['Active', 'success'] : ['Inactive', 'neutral'],
    };
@endphp

<span {{ $attributes->class(['badge', 'badge-'.$tone]) }}><span class="badge-dot" aria-hidden="true"></span>{{ $label }}</span>
