@php $persona ??= null; @endphp

<div class="grid sm:grid-cols-2 gap-x-4">
    <div class="sm:col-span-2">
        <x-field name="nombre_completo" label="Nombre completo" :value="$persona?->nombre_completo" required maxlength="150" autocomplete="off" />
    </div>
    <x-field name="cedula" label="Cédula" :value="$persona?->cedula" required maxlength="20" autocomplete="off" />
    <x-field name="numero_telefono" type="tel" label="Teléfono" :value="$persona?->numero_telefono" optional maxlength="20" autocomplete="off" />
    <x-field name="correo_electronico" type="email" label="Correo electrónico" :value="$persona?->correo_electronico" optional maxlength="150" autocomplete="off" />
    <x-field name="direccion" label="Dirección" :value="$persona?->direccion" optional autocomplete="off" />
    <x-field name="nombre_codeudor" label="Nombre del codeudor" :value="$persona?->nombre_codeudor" optional maxlength="150" autocomplete="off" />
    <div class="field">
        <label class="label" for="grupo_id">Grupo <small>(opcional)</small></label>
        <select id="grupo_id" name="grupo_id" class="input pr-10">
            <option value="">Sin grupo</option>
            @foreach (\App\Models\Grupo::orderBy('nombre')->get() as $opcion)
                <option value="{{ $opcion->id }}" @selected(old('grupo_id', $persona ? $persona->grupo_id : request('grupo')) === $opcion->id)>{{ $opcion->nombre }}</option>
            @endforeach
        </select>
        @error('grupo_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>
