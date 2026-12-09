@props(['current', 'parent' => null, 'href' => null])

<nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
        @if ($current !== 'Overview')
            <li class="{{ $parent ? 'breadcrumb-home' : '' }}"><a href="{{ url('/') }}">Overview</a></li>
            <li aria-hidden="true" class="{{ $parent ? 'breadcrumb-home' : '' }}"><x-icon name="chevron" /></li>
        @endif
        @if ($parent)
            <li><a href="{{ $href }}">{{ $parent }}</a></li>
            <li aria-hidden="true"><x-icon name="chevron" /></li>
        @endif
        <li aria-current="page">{{ $current }}</li>
    </ol>
</nav>
