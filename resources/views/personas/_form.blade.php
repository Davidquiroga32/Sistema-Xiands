@php $persona ??= null; @endphp

<div class="grid sm:grid-cols-2 gap-x-4">
    <div class="sm:col-span-2">
        <x-field name="nombre_completo" label="Nombre completo" :value="$persona?->nombre_completo" required maxlength="150" autocomplete="off" />
    </div>
    <x-field name="cedula" label="Cédula" :value="$persona?->cedula" required maxlength="20" autocomplete="off" />
    <x-field name="numero_telefono" type="tel" label="Teléfono" :value="$persona?->numero_telefono" optional maxlength="20" autocomplete="off" />
    <x-field name="correo_electronico" type="email" label="Correo electrónico" :value="$persona?->correo_electronico" optional maxlength="150" autocomplete="off" />
    <x-field name="direccion" label="Dirección" :value="$persona?->direccion" optional autocomplete="off" />
    <div class="sm:col-span-2">
        <x-field name="nombre_codeudor" label="Nombre del codeudor" :value="$persona?->nombre_codeudor" optional maxlength="150" autocomplete="off" />
    </div>
</div>
