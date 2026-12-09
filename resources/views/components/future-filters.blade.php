@props(['filters'])

<details class="future-filters no-print">
    <summary><x-icon name="filter" /> Planned filters <x-soon /><x-icon name="down" class="filter-chevron" /></summary>
    <fieldset disabled class="filter-fields">
        <legend class="sr-only">Upcoming filters</legend>
        @foreach ($filters as $label => $type)
            <label class="field">
                <span>{{ $label }}</span>
                @if ($type === 'select')
                    <select class="input"><option>All</option></select>
                @else
                    <input class="input" type="{{ $type }}">
                @endif
            </label>
        @endforeach
    </fieldset>
</details>
