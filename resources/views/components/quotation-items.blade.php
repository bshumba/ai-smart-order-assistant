@props(['items', 'currency'])

<div class="table-surface document-table">
    <table class="data-table responsive-table" aria-label="Quotation items" role="table">
        <thead role="rowgroup">
            <tr role="row">
                <th scope="col" role="columnheader">Product</th>
                <th scope="col" role="columnheader" class="numeric-cell">Quantity</th>
                <th scope="col" role="columnheader">Unit</th>
                <th scope="col" role="columnheader" class="numeric-cell">Unit price</th>
                <th scope="col" role="columnheader" class="numeric-cell">Line total</th>
            </tr>
        </thead>
        <tbody role="rowgroup">
            @forelse ($items as $item)
                <tr role="row">
                    <td role="cell" class="data-name" data-label="Product">{{ $item->product_name }}</td>
                    <td role="cell" data-label="Quantity" class="figure numeric-cell">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td role="cell" data-label="Unit">{{ $item->unit }}</td>
                    <td role="cell" data-label="Unit price" class="numeric-cell"><x-money :amount="$item->unit_price" :currency="$currency" /></td>
                    <td role="cell" data-label="Line total" class="numeric-cell"><x-money :amount="$item->line_total" :currency="$currency" /></td>
                </tr>
            @empty
                <tr role="row"><td role="cell" colspan="5">No quotation items are available.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
