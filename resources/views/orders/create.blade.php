@extends('layouts.app')

@section('title', 'Create Quotation')

@section('content')
    <x-page-header title="Create Quotation" description="Paste a customer’s order to extract items and generate a quotation." />

    <div class="order-grid">
        <div class="min-w-0">
            <div class="mode-selector" role="group" aria-label="Quotation entry mode">
                <button type="button" class="mode-option mode-current" aria-pressed="true"><x-icon name="spark" /> AI-assisted</button>
                <button type="button" class="mode-option" disabled><x-icon name="edit" /> Manual entry <x-soon /></button>
            </div>
            <x-validation-summary extraction />
            @if (session()->has('ai_failure'))
                <x-ai-failure :reason="session('ai_failure')" retry-form="order-form" class="mb-5" />
            @endif

            <form class="surface" id="order-form" action="{{ route('orders.extract') }}" method="POST" data-order-form>
                @csrf
                <div class="panel-body">
                    <h2 class="section-heading">Order message</h2>
                    <p class="section-description">Use the customer’s own words, including quantities and units.</p>

                    <div class="field mt-5">
                        @php($customerMessage = old('customer_message'))
                        <label for="customer_message">Customer message <span class="required-mark" aria-hidden="true">*</span></label>
                        <textarea name="customer_message" id="customer_message" class="input order-message" rows="7" required
                                  aria-describedby="message-guidance message-count @error('customer_message') customer_message-error @enderror"
                                  @error('customer_message') aria-invalid="true" @enderror
                                  placeholder="Paste or type the customer’s order…">{{ is_scalar($customerMessage) ? $customerMessage : '' }}</textarea>
                        <x-field-error name="customer_message" />
                        <div class="input-footer">
                            <p id="message-guidance">Maximum 5,000 characters.</p>
                            <p id="message-count" data-message-count hidden></p>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <button type="button" class="text-link" data-message-clear hidden>Clear message</button>
                    <x-button type="submit" id="submit-button" class="extract-button">
                        <span class="button-idle"><x-icon name="spark" /> Extract order</span>
                        <span class="button-loading" hidden><span class="spinner" aria-hidden="true"></span> Extracting order…</span>
                    </x-button>
                    <span data-order-announcement class="sr-only" role="status"></span>
                </div>
            </form>
        </div>

        <aside class="order-aside" aria-label="Order guidance">
            <section class="surface panel-body">
                <h2 class="section-heading">Example messages</h2>
                <p class="section-description">Select an example to fill in the message.</p>
                <div class="example-list">
                    @foreach (['I need 5 kg of beef.', 'Please prepare 15 kg of cement and 3 kg of nails.', 'I need 2.5 kg of Huletts Sugar and 1.5 litre of cooking oil.'] as $example)
                        <button type="button" class="example-button" data-message-example="{{ $example }}" disabled>
                            <x-icon name="message" />
                            <span>{{ $example }}</span>
                            <x-icon name="arrow" class="example-arrow" />
                        </button>
                    @endforeach
                </div>
            </section>
            <x-alert title="Tips for a complete order">
                Use a specific product name, a quantity and a unit for each item. For example, write “2.5 kg of Huletts Sugar.”
            </x-alert>
        </aside>
    </div>
@endsection
