@php $consignacion ??= null; @endphp

<div class="field">
    <label class="label" for="persona_id">Persona</label>
    <select id="persona_id" name="persona_id" class="input pr-10 @error('persona_id') input-invalid @enderror" required>
        <option value="">Elige una persona</option>
        @foreach ($personas as $p)
            <option value="{{ $p->id }}" @selected(old('persona_id', $consignacion?->persona_id) == $p->id)>{{ $p->nombre_completo }} — {{ $p->cedula }}</option>
        @endforeach
    </select>
    @error('persona_id')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="grid sm:grid-cols-2 gap-x-4">
    <x-money-input name="valor_consignado" label="Valor consignado" :value="$consignacion?->valor_consignado" required />
    <x-field name="fecha_consignacion" type="date" label="Fecha de consignación" :value="($consignacion?->fecha_consignacion ?? now())->format('Y-m-d')" required />
</div>

<div class="field">
    <label class="label" for="observacion">Observación <small>(opcional)</small></label>
    <textarea id="observacion" name="observacion" class="input" rows="3">{{ old('observacion', $consignacion?->observacion) }}</textarea>
    @error('observacion')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
