@extends('layouts.app')

@section('title', 'Quotation History')

@section('content')
    <x-page-header title="Quotation History" description="Browse saved quotations and see which ones require review.">
        <x-slot:actions>
            <x-button :href="route('orders.create')" icon="plus">Create quotation</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-future-filters :filters="['Reference search' => 'search', 'Status' => 'select', 'Created date' => 'date', 'Extraction method' => 'select']" />

    @if ($quotations->isEmpty())
        <x-empty-state title="No quotations to display" description="Customer orders will appear here after you generate a quotation.">
            <x-button :href="route('orders.create')" icon="plus">Create quotation</x-button>
        </x-empty-state>
    @else
        <div class="surface table-surface">
            <table class="data-table responsive-table" aria-label="Saved quotations" role="table">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Reference</th>
                        <th scope="col" role="columnheader">Customer message</th>
                        <th scope="col" role="columnheader">Status</th>
                        <th scope="col" role="columnheader">Total</th>
                        <th scope="col" role="columnheader">Created</th>
                        <th scope="col" role="columnheader"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($quotations as $quotation)
                        <tr role="row">
                            <td role="cell" data-label="Reference" class="data-reference">{{ $quotation->reference }}</td>
                            <td role="cell" data-label="Customer message" class="data-excerpt">{{ Str::limit($quotation->customer_message, 100) }}</td>
                            <td role="cell" data-label="Status"><x-status :status="$quotation->status" /></td>
                            <td role="cell" data-label="Total"><x-money :amount="$quotation->total" :currency="$quotation->currency" empty="Pending Review" /></td>
                            <td role="cell" data-label="Created">
                                <time datetime="{{ $quotation->created_at->toAtomString() }}">{{ $quotation->created_at->format('d M Y, H:i') }}</time>
                            </td>
                            <td role="cell" class="data-actions">
                                <a class="text-link" href="{{ route('quotations.show', $quotation) }}" aria-label="View quotation {{ $quotation->reference }}">View <x-icon name="arrow" /></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <x-pagination :paginator="$quotations" />
@endsection
