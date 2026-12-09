@extends('layouts.app')

@section('title', 'Quotation Review')

@section('breadcrumbs')
    <x-breadcrumbs current="Quotation Review" parent="Quotations" :href="route('quotations.index')" />
@endsection

@section('content')
    <x-page-header title="Quotation Review" description="Review extracted items and prepare corrections before confirming a quotation.">
        <x-slot:actions><x-button :href="route('quotations.index')" variant="secondary">Quotation history</x-button></x-slot:actions>
    </x-page-header>
    <x-future-notice>Corrections, revalidation and confirmation will be available when the review workflow is connected.</x-future-notice>

    @isset($quotation)
        <p class="data-reference mb-4">{{ $quotation->reference }}</p>
    @endisset

    <section class="surface panel-body form-stack" aria-labelledby="review-issues-title">
        <h2 id="review-issues-title" class="section-heading">Review issues</h2>
        @forelse ($issues ?? [] as $issue)
            <x-review-issue :title="$issue['title']" :description="$issue['description']" :original="$issue['original'] ?? null"
                            :suggestion="$issue['suggestion'] ?? null" :correction="$issue['correction'] ?? null" :products="$products ?? []" />
        @empty
            <p class="inset-empty">There are no item issues to display. The examples below show the correction controls planned for this workspace.</p>
            <details class="future-filters">
                <summary><x-icon name="info" /> Example review states <x-icon name="down" class="filter-chevron" /></summary>
                <div class="panel-body form-stack">
                    @foreach ([
                        ['Unmatched product', 'The extracted name does not match a catalogue entry.', 'product'],
                        ['Ambiguous product match', 'More than one catalogue entry could match the request.', 'product'],
                        ['Insufficient stock', 'The requested quantity exceeds available stock.', 'quantity'],
                        ['Inactive product', 'The matching product is inactive.', 'product'],
                        ['Unit mismatch', 'The requested unit differs from the catalogue unit.', 'unit'],
                        ['Missing quantity', 'The request does not specify how much to order.', 'quantity'],
                    ] as [$title, $description, $correction])
                        <x-review-issue :title="$title" :description="$description" :correction="$correction" :products="$products ?? []" />
                    @endforeach
                </div>
            </details>
        @endforelse
        <dl class="quotation-totals manual-total">
            <div><dt>Revised quotation total</dt><dd>Pending revalidation</dd></div>
        </dl>
        <div class="page-actions">
            <x-button variant="secondary" disabled>Revalidate items</x-button>
            <x-button disabled>Confirm quotation</x-button>
        </div>
    </section>
@endsection
