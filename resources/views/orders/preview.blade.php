@extends('layouts.app')

@section('title', 'Quotation Preview')

@section('breadcrumbs')
    <x-breadcrumbs current="Quotation Preview" parent="Quotations" :href="route('quotations.index')" />
@endsection

@section('content')
    <x-page-header title="Quotation Preview" description="Your quotation has been created. Review the saved items and totals." class="no-print">
        <x-slot:actions>
            <x-button :href="route('quotations.index')" variant="secondary">Quotation history</x-button>
            <x-button :href="route('orders.create')" icon="plus">Create another quotation</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-quotation-summary :quotation="$quotation" />
@endsection
