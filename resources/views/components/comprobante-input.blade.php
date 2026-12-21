{{-- Archivo de comprobante con vista previa. Emite `comprobante-elegido` con el archivo. --}}
@props(['id' => 'comprobante', 'actual' => null])

<div class="field" x-data="{
    preview: null, nombre: null,
    elegir(archivo) {
        if (this.preview) URL.revokeObjectURL(this.preview);
        this.nombre = archivo ? archivo.name : null;
        this.preview = archivo && archivo.type.startsWith('image/') ? URL.createObjectURL(archivo) : null;
        if (archivo) $dispatch('comprobante-elegido', archivo);
    },
    quitar() { $refs.archivo.value = ''; this.elegir(null); },
}">
    <span class="label">Comprobante <small>(opcional)</small></span>

    <label class="btn btn-secondary btn-block" style="border-style:dashed" for="{{ $id }}">
        <x-icon name="file" /> <span x-text="nombre ? 'Cambiar archivo' : @js($actual ? 'Reemplazar comprobante' : 'Tomar foto o elegir archivo')">Elegir archivo</span>
    </label>
    <input type="file" id="{{ $id }}" name="comprobante" class="sr-only" x-ref="archivo"
           accept="image/jpeg,image/png,image/webp,application/pdf" @change="elegir($event.target.files[0])">

    <p class="hint">Imagen o PDF de hasta 10 MB. @if ($actual) Ya hay un comprobante guardado. @endif</p>

    <div x-show="nombre" x-cloak class="card mt-2 flex items-center gap-3 p-2 pl-3">
        <img x-show="preview" :src="preview || ''" alt="Vista previa del comprobante" class="w-14 h-14 object-cover rounded-lg">
        <span class="flex-1 min-w-0 truncate" x-text="nombre"></span>
        <button type="button" class="icon-btn icon-btn-danger" @click="quitar()" aria-label="Quitar archivo"><x-icon name="trash" /></button>
    </div>

    {{ $slot }}

    @error('comprobante')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
