@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    <section class="overview-hero" aria-labelledby="overview-title">
        <div class="hero-copy">
            <h1 id="overview-title">Turn customer messages into quotations.</h1>
            <p>Extract order details from natural-language messages, validate products against your catalogue and generate accurate business quotations.</p>
            <div class="hero-actions">
                <x-button :href="route('orders.create')" icon="spark">Create AI-assisted quotation</x-button>
                <x-button :href="route('products.index')" variant="secondary">Browse product catalogue</x-button>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <svg viewBox="0 0 340 222" fill="none">
                <defs>
                    <pattern id="diagram-grid" x="4" y="1" width="18" height="18" patternUnits="userSpaceOnUse">
                        <circle cx="1" cy="1" r="1" class="diagram-dot"/>
                    </pattern>
                </defs>
                <rect width="340" height="222" fill="url(#diagram-grid)"/>
                <path d="M80 83v27h45m119 46v-45h-38" class="diagram-path" stroke-width="1.5" stroke-dasharray="4 4"/>
                <circle cx="80" cy="101" r="3.5" class="diagram-node"/>
                <circle cx="244" cy="127" r="3.5" class="diagram-node"/>
                <g class="diagram-card">
                    <rect x="24" y="29" width="116" height="62" rx="10"/>
                    <rect x="213" y="136" width="108" height="64" rx="10"/>
                </g>
                <g class="diagram-tile">
                    <rect x="37" y="43" width="27" height="27" rx="6"/>
                    <rect x="226" y="151" width="27" height="27" rx="6"/>
                </g>
                <path d="M44 49h13v10h-8l-5 4V49Zm4 4h6m-6 3h4M233 155h8l5 5v13h-13v-18Zm8 0v5h5m-9 5h5m-5 4h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M73 52h50M73 61h40M73 70h28m189 89h17m-44 8h44m-44 8h32m-32 8h23" class="diagram-lines" stroke-width="3" stroke-linecap="round"/>
                <path d="m265 157 3 3 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="123" y="65" width="90" height="90" rx="22" class="diagram-halo"/>
                <rect x="135" y="77" width="66" height="66" rx="16" fill="#0d766e"/>
                <path d="m166 91 4.3 12.7L183 108l-12.7 4.3L166 125l-4.3-12.7L149 108l12.7-4.3L166 91Z" fill="#d6fff5"/>
                <path d="M184 116v12m-6-6h12" stroke="#b7f9e9" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>
    </section>

    <section class="overview-section" aria-labelledby="quick-actions-title">
        <h2 id="quick-actions-title">Quick actions</h2>
        <div class="quick-grid">
            @foreach ([
                ['spark', 'AI-assisted quotation', 'Extract order items from a customer message.', route('orders.create')],
                ['edit', 'Manual quotation', 'Build a quotation by choosing products yourself.', null],
                ['document', 'Quotation history', 'Open saved quotations and check their status.', route('quotations.index')],
                ['box', 'Product catalogue', 'Manage products, prices, units and stock.', route('products.index')],
            ] as [$icon, $label, $description, $href])
                @if ($href)
                    <a class="surface quick-card" href="{{ $href }}">
                @else
                    <div class="surface quick-card quick-planned">
                @endif
                    <div class="quick-card-top">
                        <span class="icon-tile"><x-icon :name="$icon" /></span>
                        @if ($href)
                            <x-icon name="arrow" class="quick-arrow" />
                        @else
                            <x-soon />
                        @endif
                    </div>
                    <h3>{{ $label }}</h3>
                    <p>{{ $description }}</p>
                @if ($href)
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <section class="overview-section" aria-labelledby="workflow-title">
        <h2 id="workflow-title">How it works</h2>
        <ol class="surface workflow">
            @foreach ([
                ['message', 'Enter a message', 'Paste a customer’s request.'],
                ['spark', 'Extract order items', 'AI identifies products, quantities and units.'],
                ['shield', 'Validate the order', 'Check products, prices, units and stock.'],
                ['document', 'Generate a quotation', 'Open the saved quotation and review its status.'],
            ] as [$icon, $label, $description])
                <li>
                    <span class="workflow-icon"><x-icon :name="$icon" /></span>
                    <div>
                        <h3><span class="sr-only">Step {{ $loop->iteration }}. </span>{{ $label }}</h3>
                        <p>{{ $description }}</p>
                    </div>
                    @unless ($loop->last)<x-icon name="chevron" class="workflow-arrow" />@endunless
                </li>
            @endforeach
        </ol>
    </section>

    <section class="overview-section" aria-labelledby="capabilities-title">
        <h2 id="capabilities-title">Application capabilities</h2>
        <div class="capabilities-grid">
            <section class="surface capability-card">
                <h3><span class="icon-tile"><x-icon name="check" /></span> Available now</h3>
                <ul>
                    @foreach (['AI order extraction', 'Gemini integration', 'Product catalogue management', 'Database-driven price calculation', 'Stock and unit validation', 'Quotation generation', 'Queued quotation notifications'] as $capability)
                        <li><x-icon name="check" />{{ $capability }}</li>
                    @endforeach
                </ul>
            </section>
            <section class="surface capability-card capability-planned">
                <h3><span class="icon-tile"><x-icon name="clock" /></span> Planned features</h3>
                <ul>
                    @foreach (['Manual quotation creation', 'Rule-based extraction', 'Automatic AI provider fallback', 'OpenAI as an alternative provider', 'Product retrieval using RAG', 'Semantic product search'] as $capability)
                        <li><x-icon name="clock" />{{ $capability }}</li>
                    @endforeach
                </ul>
            </section>
        </div>
    </section>
@endsection
