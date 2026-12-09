@php
    $productField = "items.$index.product_id";
    $quantityField = "items.$index.quantity";
    $productId = $item['product_id'] ?? null;
    $productId = is_scalar($productId) ? (string) $productId : '';
    $quantity = $item['quantity'] ?? null;
    $hasSelectedProduct = $products->contains(fn ($product) => (string) $product->id === $productId);
@endphp

<div class="manual-row" data-manual-row="{{ $index }}">
    <div class="field">
        <label for="manual-product-{{ $index }}">Product</label>
        <select class="input" id="manual-product-{{ $index }}" name="items[{{ $index }}][product_id]" data-manual-product required
                aria-describedby="manual-product-{{ $index }}-feedback @error($productField) {{ $productField }}-error @enderror"
                @error($productField) aria-invalid="true" @enderror>
            <option value="">{{ $productId !== '' && ! $hasSelectedProduct ? 'Previously selected product is unavailable' : 'Select a product' }}</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock_quantity }}" data-unit="{{ $product->unit }}"
                        @selected((string) $product->id === $productId)>{{ $product->name }}</option>
            @endforeach
        </select>
        @error($productField)
            <div data-manual-server-error><x-field-error :name="$productField" /></div>
        @enderror
        <p class="field-error" id="manual-product-{{ $index }}-feedback" data-manual-feedback hidden>Choose a product that is not already in the order.</p>
    </div>
    <div class="field">
        <label for="manual-quantity-{{ $index }}">Quantity</label>
        <input class="input" type="number" inputmode="decimal" min="0" step="any" id="manual-quantity-{{ $index }}"
               name="items[{{ $index }}][quantity]" value="{{ is_scalar($quantity) ? $quantity : '' }}" data-manual-quantity required
               aria-describedby="manual-quantity-{{ $index }}-feedback @error($quantityField) {{ $quantityField }}-error @enderror"
               @error($quantityField) aria-invalid="true" @enderror>
        @error($quantityField)
            <div data-manual-server-error><x-field-error :name="$quantityField" /></div>
        @enderror
        <p class="field-error" id="manual-quantity-{{ $index }}-feedback" data-manual-feedback hidden>Enter a quantity greater than zero.</p>
    </div>
    @error("items.$index")
        <p class="field-error col-span-full">{{ $message }}</p>
    @enderror
    <dl class="manual-figures">
        <div><dt>Unit</dt><dd data-manual-unit>—</dd></div>
        <div><dt>Unit price</dt><dd data-manual-price>—</dd></div>
        <div><dt>Available stock</dt><dd data-manual-stock>—</dd></div>
        <div><dt>Estimated line total</dt><dd data-manual-line>—</dd></div>
    </dl>
    <button type="button" class="text-link danger-link" data-manual-remove hidden>Remove product</button>
</div>
