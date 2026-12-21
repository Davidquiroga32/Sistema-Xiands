@props(['name', 'id' => null, 'value' => '', 'label' => 'Valor'])

@php
    $inputId = $id ?? $name;
    $rawValue = old($name, $value);
    $raw = is_numeric($rawValue) ? (int) $rawValue : null;
@endphp

<div class="field"
    x-data="{
        raw: @js($raw),
        display: @js($raw ? number_format($raw, 0, ',', '.') : ''),
        set(valor) {
            const digitos = String(valor ?? '').replace(/\D/g, '');
            this.raw = digitos ? parseInt(digitos) : '';
            this.display = digitos ? this.raw.toLocaleString('es-CO') : '';
        },
        escribir(el) {
            const desdeElFinal = el.value.length - el.selectionStart;
            this.set(el.value);
            el.value = this.display;
            const pos = Math.max(0, this.display.length - desdeElFinal);
            el.setSelectionRange(pos, pos);
        },
    }"
    @set-money-{{ str_replace('_', '-', $inputId) }}.window="set(Math.round($event.detail))"
>
    <label class="label" for="{{ $inputId }}_display">{{ $label }}</label>
    <div class="input-wrap">
        <span class="lead">$</span>
        <input
            type="text"
            id="{{ $inputId }}_display"
            class="input money text-lg font-medium @error($name) input-invalid @enderror"
            inputmode="numeric"
            placeholder="0"
            autocomplete="off"
            :value="display"
            @input="escribir($el)"
            {{ $attributes->only('required') }}
        >
    </div>
    <input type="hidden" name="{{ $name }}" id="{{ $inputId }}" value="{{ $raw }}" :value="raw">
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
