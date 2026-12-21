@props(['name' => 'password', 'label' => 'Contraseña', 'id' => null, 'bag' => 'default', 'hint' => null, 'optional' => false])

@php
    $fieldId = $id ?? $name;
    $error = $errors->getBag($bag)->first($name);
@endphp

<div class="field">
    <label class="label" for="{{ $fieldId }}">{{ $label }} @if ($optional)<small>(opcional)</small>@endif</label>
    <div class="input-wrap" x-data="{ visible: false }">
        <input
            type="password"
            :type="visible ? 'text' : 'password'"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            style="padding-right:3.25rem"
            @if ($error) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif
            {{ $attributes->class(['input', 'input-invalid' => $error]) }}
        >
        <button type="button" class="pw-toggle" @click="visible = !visible"
                aria-label="Mostrar contraseña" :aria-label="visible ? 'Ocultar contraseña' : 'Mostrar contraseña'">
            <x-icon name="eye" x-show="!visible" />
            <x-icon name="eye-off" x-show="visible" x-cloak />
        </button>
    </div>
    @if ($hint)
        <p class="hint">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="error" id="{{ $fieldId }}-error">{{ $error }}</p>
    @endif
</div>
