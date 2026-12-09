@extends('layouts.app')

@section('title', 'Manual Quotation')

@section('content')
    @php
        $formCustomerMessage = old('customer_message', $customerMessage ?? '');
        $submittedItems = old('items');
        $items = is_array($submittedItems)
            ? array_filter($submittedItems, fn ($index) => ctype_digit((string) $index), ARRAY_FILTER_USE_KEY)
            : [];

        if ($items === [] && $products->isNotEmpty()) {
            $items = [[]];
        }
    @endphp

    <x-page-header title="Manual Quotation" description="Build a quotation by choosing catalogue products and entering quantities." />
    <x-quotation-mode manual />
    <x-validation-summary />

    <form class="surface" action="{{ route('orders.manual.store') }}" method="POST" data-manual-form data-catalogue-size="{{ $products->count() }}">
        @csrf
        <div class="panel-body form-stack">
            <div class="field">
                <label for="manual-message">Original customer message <span class="field-optional">Optional</span></label>
                <textarea class="input" id="manual-message" name="customer_message" rows="3" maxlength="5000"
                          @error('customer_message') aria-invalid="true" aria-describedby="customer_message-error" @enderror>{{ is_scalar($formCustomerMessage) ? $formCustomerMessage : '' }}</textarea>
                <x-field-error name="customer_message" />
            </div>
            <div class="inline-heading form-section">
                <div>
                    <h2 class="section-heading">Order items</h2>
                    <p class="section-description">Select a product and enter the quantity in its catalogue unit.</p>
                </div>
                @if ($products->isNotEmpty())
                    <x-button variant="secondary" icon="plus" data-manual-add disabled>Add another product</x-button>
                @endif
            </div>
            @if ($products->isEmpty())
                <x-alert title="No active products are available">
                    <a class="text-link" href="{{ route('products.index') }}">Open the product catalogue</a> to add or activate a product.
                </x-alert>
            @endif
            <p class="inset-empty" data-manual-empty @if ($items !== [] || $products->isEmpty()) hidden @endif>There are no items in this order.</p>
            <div class="form-stack" data-manual-rows>
                @foreach ($items as $index => $item)
                    @include('orders.manual-row', ['index' => $index, 'item' => is_array($item) ? $item : []])
                @endforeach
            </div>
            <template data-manual-template>
                @include('orders.manual-row', ['index' => '__index__', 'item' => []])
            </template>
            <dl class="quotation-totals manual-total">
                <div><dt>Estimated quotation total</dt><dd data-manual-total data-currency="{{ config('services.quotation.currency', 'USD') }}" aria-live="polite">—</dd></div>
            </dl>
            <p class="field-hint">The server calculates final prices and checks stock when you submit.</p>
        </div>
        <div class="panel-footer product-form-footer">
            <x-button :href="route('orders.create')" variant="secondary">AI-assisted quotation</x-button>
            <x-button type="submit" data-manual-submit :disabled="$products->isEmpty()">
                <span class="button-idle">Create quotation</span>
                <span class="button-loading" hidden><span class="spinner" aria-hidden="true"></span> Creating quotation…</span>
            </x-button>
            <span class="sr-only" role="status" data-manual-announcement></span>
        </div>
    </form>
@endsection
