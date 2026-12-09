<div class="form-width">
    <x-validation-summary />

    <form action="{{ $action }}" method="POST" class="surface">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <div class="panel-body form-stack">
            <section class="form-stack" aria-labelledby="details-title">
                <div>
                    <h2 class="section-heading" id="details-title">Product information</h2>
                    <p class="section-description">Use the product name customers are likely to request.</p>
                </div>
                <x-product-field name="name" label="Product name" :value="$product?->name" maxlength="255" placeholder="e.g. Huletts Sugar" />
                <div class="field">
                    @php($description = old('description', $product?->description))
                    <label for="description">Description <span class="field-optional">Optional</span></label>
                    <textarea id="description" name="description" class="input" rows="3" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                              placeholder="Add useful details about the product">{{ is_scalar($description) ? $description : '' }}</textarea>
                    <x-field-error name="description" />
                </div>
            </section>

            <section class="form-stack form-section" aria-labelledby="stock-title">
                <div>
                    <h2 class="section-heading" id="stock-title">Pricing and stock</h2>
                    <p class="section-description">Set the price and available quantity for the selected unit.</p>
                </div>
                <div class="product-fields">
                    <x-product-field name="price" label="Unit price" type="number" :value="$product?->price" min="0.01" step="any" inputmode="decimal" :hint="'Currency: '.config('services.quotation.currency', 'USD')" />
                    <x-product-field name="stock_quantity" label="Available stock" type="number" :value="$product?->stock_quantity" min="0" step="any" inputmode="decimal" hint="Enter the quantity on hand." />
                    <x-product-field name="unit" label="Unit" :value="$product?->unit" maxlength="50" placeholder="e.g. kg" hint="Use the unit customers order in." />
                </div>
            </section>

            <div class="field form-section">
                @php($active = old('is_active', $product ? (int) $product->is_active : 1))
                <label for="is_active">Catalogue status</label>
                <select id="is_active" name="is_active" class="input status-select" required aria-describedby="status-hint @error('is_active') is_active-error @enderror" @error('is_active') aria-invalid="true" @enderror>
                    <option value="1" @selected(in_array($active, [true, 1, '1'], true))>Active</option>
                    <option value="0" @selected(in_array($active, [false, 0, '0'], true))>Inactive</option>
                </select>
                <p id="status-hint" class="field-hint">Requests for inactive products are flagged for review.</p>
                <x-field-error name="is_active" />
            </div>
        </div>

        <div class="panel-footer product-form-footer">
            <x-button :href="route('products.index')" variant="secondary">Cancel</x-button>
            <x-button type="submit">{{ $product ? 'Save changes' : 'Add product' }}</x-button>
        </div>
    </form>
</div>
