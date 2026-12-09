@extends('layouts.app')

@section('title', 'Quotation Details')

@section('breadcrumbs')
    <x-breadcrumbs current="Quotation Details" parent="Quotations" :href="route('quotations.index')" />
@endsection

@section('content')
    <x-page-header title="Quotation Details" class="no-print">
        <x-slot:actions>
            <x-button variant="secondary" icon="print" data-print>Print quotation</x-button>
            <x-button :href="route('orders.create')" icon="plus">Create another quotation</x-button>
        </x-slot:actions>
    </x-page-header>

    <a class="text-link quotation-back no-print" href="{{ route('quotations.index') }}"><x-icon name="arrow" /> Back to quotation history</a>
    <x-quotation-summary :quotation="$quotation" />
@endsection
