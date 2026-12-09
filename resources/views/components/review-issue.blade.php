@props(['title', 'description', 'original' => null, 'suggestion' => null, 'correction' => null, 'products' => []])

<article class="review-issue">
    <header>
        <span class="icon-tile warning-tile"><x-icon name="warning" /></span>
        <div>
            <h3>{{ $title }}</h3>
            <p>{{ $description }}</p>
        </div>
    </header>
    @if ($original !== null || $suggestion !== null)
        <dl class="issue-values">
            @if ($original !== null)<div><dt>Original value</dt><dd>{{ $original }}</dd></div>@endif
            @if ($suggestion !== null)<div><dt>Suggested correction</dt><dd>{{ $suggestion }}</dd></div>@endif
        </dl>
    @endif
    @if ($correction)
        <fieldset class="issue-controls" disabled>
            <legend class="sr-only">Proposed correction</legend>
            @if ($correction === 'product')
                <label class="field">
                    <span>Alternative product</span>
                    <select class="input">
                        <option>Select a product</option>
                        @foreach ($products as $product)<option>{{ data_get($product, 'name') }}</option>@endforeach
                    </select>
                </label>
            @elseif ($correction === 'quantity')
                <label class="field"><span>Corrected quantity</span><input type="number" class="input" inputmode="decimal" step="any" min="0"></label>
            @elseif ($correction === 'unit')
                <label class="field"><span>Corrected unit</span><input class="input"></label>
            @endif
            {{ $slot }}
        </fieldset>
    @endif
</article>
