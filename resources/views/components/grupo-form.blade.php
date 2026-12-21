{{-- Ventana para crear o editar un grupo. `show` es la variable de Alpine que la abre. --}}
@props(['show', 'grupo' => null])

@php $colorActual = old('color', $grupo?->color ?? 'petroleo'); @endphp

<x-bottom-sheet :show="$show" :title="$grupo ? 'Editar grupo' : 'Nuevo grupo'">
    <form method="POST" action="{{ $grupo ? route('grupos.update', $grupo) : route('grupos.store') }}">
        @csrf
        @if ($grupo) @method('PUT') @endif

        <x-field name="nombre" id="grupo_nombre" label="Nombre" :value="$grupo?->nombre" hint="Una ciudad, una ruta, un barrio, lo que te sirva." required maxlength="60" autocomplete="off" />

        <fieldset class="field">
            <legend class="label">Color</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\Grupo::COLORES as $clave => $nombreColor)
                    <label class="swatch g-{{ $clave }}" title="{{ $nombreColor }}">
                        <input type="radio" name="color" value="{{ $clave }}" class="sr-only" @checked($colorActual === $clave) aria-label="{{ $nombreColor }}">
                        <x-icon name="check" size="20" />
                    </label>
                @endforeach
            </div>
            @error('color')
                <p class="error">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="sheet-actions">
            <button type="button" class="btn btn-secondary" @click="{{ $show }} = false">Cancelar</button>
            <button type="submit" class="btn btn-primary">{{ $grupo ? 'Guardar cambios' : 'Crear grupo' }}</button>
        </div>
    </form>
</x-bottom-sheet>
