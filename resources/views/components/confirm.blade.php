{{-- Botón que pide confirmación antes de enviar un formulario. --}}
@props(['action', 'method' => 'POST', 'title', 'message', 'confirm', 'danger' => true, 'label' => null])

<div x-data="{ confirmar: false }" class="contents">
    <button type="button" @click="confirmar = true" {{ $attributes->merge(['class' => 'btn btn-danger-soft']) }} @if ($label) aria-label="{{ $label }}" title="{{ $label }}" @endif>
        {{ $slot }}
    </button>

    <x-bottom-sheet show="confirmar" :title="$title">
        <p class="text-muted">{{ $message }}</p>
        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($method !== 'POST') @method($method) @endif
            <div class="sheet-actions">
                <button type="button" class="btn btn-secondary" @click="confirmar = false">Cancelar</button>
                <button type="submit" class="btn {{ $danger ? 'btn-danger' : 'btn-primary' }}">{{ $confirm }}</button>
            </div>
        </form>
    </x-bottom-sheet>
</div>
