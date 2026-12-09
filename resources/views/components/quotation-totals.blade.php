@props(['quotation'])

<dl class="quotation-totals">
    <div>
        <dt>Subtotal</dt>
        <dd><x-money :amount="$quotation->subtotal" :currency="$quotation->currency" empty="Pending Review" /></dd>
    </div>
    <div>
        <dt>Total</dt>
        <dd><x-money :amount="$quotation->total" :currency="$quotation->currency" empty="Pending Review" /></dd>
    </div>
</dl>
