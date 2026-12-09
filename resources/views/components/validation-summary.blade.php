@props(['extraction' => false])

@if (isset($errors) && $errors->any())
    <x-alert tone="error" title="Check the information below" class="mb-5">
        <ul class="validation-list">
            @foreach ($errors->getMessages() as $field => $messages)
                @if ($extraction && $field === 'items')
                    <li>We could not identify a complete order. Please specify the products, quantities and units required.</li>
                @else
                    @foreach ($messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                @endif
            @endforeach
        </ul>
    </x-alert>
@endif
