{{-- Hoja inferior en móvil, ventana centrada en escritorio. `show` es la variable de Alpine que la abre. --}}
@props(['show', 'title' => '', 'titleExpr' => null])

<template x-teleport="body">
    <div class="sheet-overlay" x-show="{{ $show }}" x-cloak x-transition.opacity.duration.150ms
         @click.self="{{ $show }} = false" @keydown.escape.window="{{ $show }} = false">
        <div class="sheet" role="dialog" aria-modal="true" @if ($titleExpr) :aria-label="{{ $titleExpr }}" @else aria-label="{{ $title }}" @endif
             x-trap.noscroll="{{ $show }}">
            <div class="sheet-head">
                <h2 @if ($titleExpr) x-text="{{ $titleExpr }}" @endif>{{ $title }}</h2>
                <button type="button" class="icon-btn" @click="{{ $show }} = false" aria-label="Cerrar"><x-icon name="close" /></button>
            </div>
            {{ $slot }}
        </div>
    </div>
</template>
