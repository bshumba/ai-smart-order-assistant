@extends('layouts.app')

@section('title', 'AI Settings')

@section('content')
    <x-page-header title="AI Settings" description="Planned controls for providers, fallback behaviour and extraction." />
    <x-future-notice>Provider settings will become available when configuration is supported. Credentials will be managed on the server.</x-future-notice>

    <div class="form-stack">
        <section class="surface panel-body form-stack" aria-labelledby="providers-title">
            <h2 class="section-heading" id="providers-title">AI providers</h2>
            <div class="capabilities-grid">
                @foreach (['Gemini', 'OpenAI'] as $provider)
                    <fieldset class="provider-card form-stack" disabled>
                        <legend>{{ $provider }}</legend>
                        <p class="data-pending">Configuration status unavailable</p>
                        <label class="check-field"><input type="checkbox"> Enable {{ $provider }}</label>
                        <label class="field"><span>Model</span><select class="input"><option>Select a model</option></select></label>
                    </fieldset>
                @endforeach
            </div>
            <fieldset disabled class="capabilities-grid">
                <legend class="sr-only">Provider priority</legend>
                <label class="field"><span>Primary provider</span><select class="input"><option>Select a primary provider</option><option>Gemini</option><option>OpenAI</option></select></label>
                <label class="field"><span>Secondary provider</span><select class="input"><option>Select a secondary provider</option><option>Gemini</option><option>OpenAI</option></select></label>
            </fieldset>
        </section>

        <section class="surface panel-body form-stack" aria-labelledby="fallback-title">
            <h2 class="section-heading" id="fallback-title">Fallback strategy</h2>
            <ol class="fallback-steps">
                @foreach (['Gemini', 'OpenAI', 'Rule-based extraction', 'Manual entry'] as $step)
                    <li>{{ $step }} @unless ($loop->last)<x-icon name="arrow" />@endunless</li>
                @endforeach
            </ol>
            <x-alert tone="warning" title="OpenAI API charges">OpenAI usage may incur charges and should only be used when explicitly enabled.</x-alert>
        </section>

        <section class="surface panel-body form-stack" aria-labelledby="settings-title">
            <h2 class="section-heading" id="settings-title">Extraction settings</h2>
            <fieldset class="form-stack" disabled>
                <legend class="sr-only">Extraction settings preview</legend>
                <label class="field status-select"><span>Request timeout in seconds</span><input class="input" type="number" min="1"></label>
                @foreach (['Multilingual extraction', 'Catalogue retrieval using RAG', 'Rule-based fallback', 'Manual ordering fallback'] as $setting)
                    <label class="check-field"><input type="checkbox"> {{ $setting }}</label>
                @endforeach
                <div><x-button disabled>Save settings</x-button></div>
            </fieldset>
        </section>
    </div>
@endsection
