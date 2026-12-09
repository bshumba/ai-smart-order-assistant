@extends('layouts.app')

@section('title', 'Product Aliases')

@section('breadcrumbs')
    <x-breadcrumbs current="Product Aliases" parent="Products" :href="route('products.index')" />
@endsection

@section('content')
    <x-page-header title="Product Aliases" description="Connect alternative names to a catalogue product for future database and AI-assisted retrieval." />
    <x-future-notice>Alias management will be available when catalogue retrieval is connected.</x-future-notice>

    <div class="order-grid">
        <section class="surface panel-body form-stack" aria-labelledby="alias-existing">
            <h2 id="alias-existing" class="section-heading">Existing aliases</h2>
            @forelse ($aliases ?? [] as $alias)
                <div class="future-list-row">
                    <div>
                        <p class="data-name">{{ data_get($alias, 'name') }}</p>
                        <p>{{ data_get($alias, 'product_name') }} @if (data_get($alias, 'language')) · {{ data_get($alias, 'language') }} @endif</p>
                    </div>
                    <div class="row-actions">
                        <x-button variant="secondary" disabled>Edit</x-button>
                        <x-button variant="secondary" disabled>Remove</x-button>
                    </div>
                </div>
            @empty
                <p class="inset-empty">There are no configured aliases to display.</p>
            @endforelse
            <h3 class="section-heading">Illustrative mappings</h3>
            <dl class="alias-examples">
                @foreach (['Sugar' => 'Huletts Sugar', 'Simende' => 'Cement', 'Esimende' => 'Cement'] as $alias => $canonical)
                    <div><dt>{{ $alias }}</dt><dd><x-icon name="arrow" />{{ $canonical }}</dd></div>
                @endforeach
            </dl>
        </section>
        <section class="surface panel-body form-stack" aria-labelledby="alias-add">
            <h2 id="alias-add" class="section-heading">Add alias</h2>
            <fieldset disabled class="form-stack">
                <legend class="sr-only">Alias details</legend>
                <label class="field">
                    <span>Catalogue product</span>
                    <select class="input">
                        <option>Select a product</option>
                        @foreach ($products ?? [] as $product)<option>{{ data_get($product, 'name') }}</option>@endforeach
                    </select>
                </label>
                <label class="field"><span>Canonical product name</span><input class="input" readonly></label>
                <label class="field"><span>Alternative product name</span><input class="input"></label>
                <label class="field"><span>Language <span class="field-optional">Optional</span></span><input class="input"></label>
                <div><x-button disabled>Add alias</x-button></div>
            </fieldset>
        </section>
    </div>
@endsection
