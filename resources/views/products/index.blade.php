@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <x-page-header title="Product Catalogue" description="Manage the products, prices and stock used to generate quotations.">
        <x-slot:actions>
            <x-button :href="route('products.create')" icon="plus">Add product</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-future-filters :filters="['Product search' => 'search', 'Stock level' => 'select', 'Status' => 'select']" />

    @if ($products->isEmpty())
        <x-empty-state title="No products to display" description="Add products to your catalogue so customer orders can be matched and priced." icon="box">
            <x-button :href="route('products.create')" icon="plus">Add product</x-button>
        </x-empty-state>
    @else
        <div class="surface table-surface">
            <table class="data-table responsive-table" aria-label="Product catalogue" role="table">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Product name</th>
                        <th scope="col" role="columnheader">Price</th>
                        <th scope="col" role="columnheader">Available stock</th>
                        <th scope="col" role="columnheader">Unit</th>
                        <th scope="col" role="columnheader">Status</th>
                        <th scope="col" role="columnheader">Actions</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($products as $product)
                        <tr role="row">
                            <td role="cell" class="data-name" data-label="Product">{{ $product->name }}</td>
                            <td role="cell" data-label="Price"><x-money :amount="$product->price" :currency="config('services.quotation.currency', 'USD')" /></td>
                            <td role="cell" data-label="Available stock" class="figure">{{ number_format((float) $product->stock_quantity, 2) }}</td>
                            <td role="cell" data-label="Unit">{{ $product->unit }}</td>
                            <td role="cell" data-label="Status"><x-status :active="$product->is_active" /></td>
                            <td role="cell" class="data-actions">
                                <div class="row-actions">
                                    <a class="text-link" href="{{ route('products.edit', $product) }}" aria-label="Edit {{ $product->name }}">Edit</a>
                                    @if ($product->is_active)
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" data-confirm-product="{{ $product->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-link danger-link" type="submit" aria-label="Deactivate {{ $product->name }}">Deactivate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-confirm-dialog id="deactivate-product" title="Deactivate product?" action="Deactivate product">
            <p><strong data-confirm-name></strong> will be marked inactive and flagged for review if requested in a new quotation.</p>
        </x-confirm-dialog>
    @endif
    <x-pagination :paginator="$products" />
@endsection
