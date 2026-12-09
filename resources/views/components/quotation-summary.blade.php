@props(['quotation'])

<article class="surface quotation-document" aria-label="Quotation {{ $quotation->reference }}">
    <header class="document-header">
        <div class="document-brand">
            <x-brand />
            <div>
                <p>AI Smart Order Assistant</p>
                <h2>Quotation</h2>
            </div>
        </div>
        <x-status :status="$quotation->status" />
    </header>

    <dl class="document-meta">
        <div>
            <dt>Reference</dt>
            <dd class="data-reference">{{ $quotation->reference }}</dd>
        </div>
        <div>
            <dt>Created</dt>
            <dd><time datetime="{{ $quotation->created_at->toAtomString() }}">{{ $quotation->created_at->format('d M Y, H:i') }}</time></dd>
        </div>
    </dl>

    @if ($quotation->status === \App\Enums\QuotationStatus::NeedsReview)
        <div class="document-notice">
            <x-alert tone="warning" title="This quotation requires manual review">
                Some items could not be matched or validated. Review the items before using this quotation.
            </x-alert>
        </div>
    @endif

    <section class="document-message" aria-labelledby="original-message-title">
        <h3 id="original-message-title">Original customer message</h3>
        <blockquote>{{ $quotation->customer_message }}</blockquote>
    </section>

    <section class="document-items" aria-labelledby="quotation-items-title">
        <h3 id="quotation-items-title">Quotation items</h3>
        <x-quotation-items :items="$quotation->items" :currency="$quotation->currency" />
    </section>
    <x-quotation-totals :quotation="$quotation" />
</article>
