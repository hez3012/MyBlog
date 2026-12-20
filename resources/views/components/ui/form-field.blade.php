@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
    'value' => '',
    'placeholder' => null,
    'maxlength' => null,
    'autocomplete' => 'off',
    'required' => true,
])

<div class="field">
    <label class="field__label" for="field-{{ $name }}">{{ $label }}</label>
    <input
        id="field-{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        @if ($placeholder !== null) placeholder="{{ $placeholder }}" @endif
        class="field__input"
        data-field-input="{{ $name }}"
        aria-describedby="field-hint-{{ $name }} field-error-{{ $name }}"
        autocomplete="{{ $autocomplete }}"
        @if ($maxlength !== null) maxlength="{{ $maxlength }}" @endif
        @if ($required) required @endif
    >
    @if ($hint)
        <p class="field__hint" id="field-hint-{{ $name }}">{{ $hint }}</p>
    @endif
    <p class="field__error" id="field-error-{{ $name }}" data-field-error="{{ $name }}" hidden></p>
</div>
