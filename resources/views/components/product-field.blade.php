@props(['name', 'label', 'value' => null, 'type' => 'text', 'hint' => null])

@php($fieldValue = old($name, $value))
<div class="field">
    <label for="{{ $name }}">{{ $label }} <span class="required-mark" aria-hidden="true">*</span></label>
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ is_scalar($fieldValue) ? $fieldValue : '' }}" required
        @if ($hint || $errors->has($name)) aria-describedby="{{ trim(($hint ? $name.'-hint ' : '').($errors->has($name) ? $name.'-error' : '')) }}" @endif
        @error($name) aria-invalid="true" @enderror
        {{ $attributes->class('input') }}>
    @if ($hint)
        <p id="{{ $name }}-hint" class="field-hint">{{ $hint }}</p>
    @endif
    <x-field-error :name="$name" />
</div>
