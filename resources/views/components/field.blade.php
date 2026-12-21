@props(['name', 'label', 'type' => 'text', 'value' => null, 'id' => null, 'hint' => null, 'optional' => false])

@php
    $fieldId = $id ?? $name;
    $error = $errors->first($name);
@endphp

<div class="field">
    <label class="label" for="{{ $fieldId }}">{{ $label }} @if ($optional)<small>(opcional)</small>@endif</label>
    <input
        type="{{ $type }}"
        id="{{ $fieldId }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if ($error) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif
        {{ $attributes->class(['input', 'input-invalid' => $error]) }}
    >
    @if ($hint)
        <p class="hint">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="error" id="{{ $fieldId }}-error">{{ $error }}</p>
    @endif
</div>
