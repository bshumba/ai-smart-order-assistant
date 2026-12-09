@extends('layouts.app')

@section('title', 'Manual Quotation')

@section('content')
    <x-page-header title="Manual Quotation" description="Build a quotation by choosing catalogue products and entering quantities." />
    <x-future-notice>Manual quotations are in development. You can generate an AI-assisted quotation today.</x-future-notice>
    <x-validation-summary />

    <form class="surface" data-manual-form>
        <div class="panel-body form-stack">
            <label class="field">
                <span>Original customer message <span class="field-optional">Optional</span></span>
                <textarea class="input" rows="3"></textarea>
            </label>
            <div class="inline-heading form-section">
                <div>
                    <h2 class="section-heading">Order items</h2>
                    <p class="section-description">Select a product and enter the quantity in its catalogue unit.</p>
                </div>
                <x-button variant="secondary" icon="plus" data-manual-add disabled>Add another product</x-button>
            </div>
            <p class="inset-empty" data-manual-empty>There are no items in this order.</p>
            <div class="form-stack" data-manual-rows></div>
            <template data-manual-template>
                <div class="manual-row" data-manual-row>
                    <div class="field">
                        <label data-manual-product-label>Product</label>
                        <select class="input" data-manual-product>
                            <option value="">Select a product</option>
                            @forelse ($products ?? [] as $product)
                                <option value="{{ data_get($product, 'id') }}" data-price="{{ data_get($product, 'price') }}" data-stock="{{ data_get($product, 'stock_quantity') }}" data-unit="{{ data_get($product, 'unit') }}">{{ data_get($product, 'name') }}</option>
                            @empty
                                <option disabled>Catalogue data is unavailable in this preview</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="field">
                        <label data-manual-quantity-label>Quantity</label>
                        <input class="input" type="number" inputmode="decimal" min="0" step="any" data-manual-quantity>
                        <span class="field-error" data-manual-error hidden>Enter a quantity greater than zero.</span>
                    </div>
                    <dl class="manual-figures">
                        <div><dt>Unit</dt><dd data-manual-unit>—</dd></div>
                        <div><dt>Unit price</dt><dd data-manual-price>—</dd></div>
                        <div><dt>Available stock</dt><dd data-manual-stock>—</dd></div>
                        <div><dt>Line total</dt><dd data-manual-line>—</dd></div>
                    </dl>
                    <button type="button" class="text-link danger-link" data-manual-remove>Remove product</button>
                </div>
            </template>
            <dl class="quotation-totals manual-total">
                <div><dt>Estimated quotation total</dt><dd data-manual-total data-currency="{{ $currency ?? config('services.quotation.currency', 'USD') }}" aria-live="polite">—</dd></div>
            </dl>
            <p class="field-hint">The server will confirm final prices and stock when manual quotation creation is available.</p>
        </div>
        <div class="panel-footer product-form-footer">
            <x-button :href="route('orders.create')" variant="secondary">AI-assisted quotation</x-button>
            <x-button type="submit" disabled>Create quotation</x-button>
        </div>
    </form>
@endsection
