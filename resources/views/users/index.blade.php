@extends('layouts.app')

@section('title', 'Usuarios')

@php
    // Si la validación falló, se vuelve a abrir la ventana con lo que se había escrito.
    $formulario = [
        'id' => old('_usuario'),
        'name' => old('name', ''),
        'email' => old('email', ''),
        'role' => old('role', 'secretaria'),
    ];
@endphp

@section('content')
<div x-data="{
    abierto: @js($errors->any()),
    f: @js($formulario),
    nuevo() { this.f = { id: null, name: '', email: '', role: 'secretaria' }; this.abierto = true; },
    editar(usuario) { this.f = { ...usuario }; this.abierto = true; },
}">
    <x-page-header title="Usuarios" subtitle="Personas con acceso al sistema.">
        <button type="button" class="btn btn-primary" @click="nuevo()"><x-icon name="plus" /> Nuevo usuario</button>
    </x-page-header>

    <div class="card rows">
        @foreach ($users as $user)
            @php $rol = $user->roles->first()?->name ?? 'secretaria'; @endphp
            <div class="row">
                <x-avatar :nombre="$user->name" class="hidden sm:flex" />
                <div class="row-main">
                    <div class="row-title">{{ $user->name }} @if ($user->is(Auth::user()))<span class="font-normal text-muted">(tú)</span>@endif</div>
                    <div class="row-meta">{{ $user->email }}</div>
                    <span class="badge mt-1 sm:hidden {{ $rol === 'administradora' ? 'badge-primary' : '' }}">{{ ucfirst($rol) }}</span>
                </div>
                <span class="badge hidden sm:inline-flex {{ $rol === 'administradora' ? 'badge-primary' : '' }}">{{ ucfirst($rol) }}</span>
                <div class="flex">
                    <button type="button" class="icon-btn" aria-label="Editar a {{ $user->name }}" title="Editar"
                            @click="editar(@js(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $rol]))"><x-icon name="edit" /></button>
                    @unless ($user->is(Auth::user()))
                        <x-confirm :action="route('users.destroy', $user)" method="DELETE" title="Eliminar usuario" confirm="Eliminar"
                            :message="$user->name.' ya no podrá entrar al sistema. No se puede deshacer.'"
                            :label="'Eliminar a '.$user->name" class="!w-11 !min-h-[44px] !px-0 !border-0"><x-icon name="trash" /></x-confirm>
                    @endunless
                </div>
            </div>
        @endforeach
    </div>

    <x-bottom-sheet show="abierto" title-expr="f.id ? 'Editar usuario' : 'Nuevo usuario'">
        <form method="POST" action="{{ route('users.store') }}" :action="f.id ? @js(url('usuarios')) + '/' + f.id : @js(route('users.store'))">
            @csrf
            <template x-if="f.id"><input type="hidden" name="_method" value="PATCH"></template>
            <input type="hidden" name="_usuario" :value="f.id ?? ''">

            <x-field name="name" label="Nombre" id="usuario_name" x-model="f.name" required autocomplete="off" />
            <x-field name="email" type="email" label="Correo electrónico" id="usuario_email" x-model="f.email" required autocomplete="off" />

            <div class="field">
                <label class="label" for="usuario_role">Rol</label>
                <select id="usuario_role" name="role" class="input pr-10" x-model="f.role" required>
                    <option value="secretaria">Secretaria</option>
                    <option value="administradora">Administradora</option>
                </select>
                <p class="hint" x-text="f.id == @js(Auth::id()) ? 'No puedes cambiar tu propio rol.' : (f.role === 'administradora' ? 'Acceso total, incluidos usuarios e intereses.' : 'Registra personas y consignaciones. No administra usuarios.')"></p>
                @error('role')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <x-password-input id="usuario_password" label="Contraseña" hint="Mínimo 8 caracteres. Al editar, déjala vacía para conservar la actual." ::required="!f.id" autocomplete="new-password" />
            <x-password-input id="usuario_password_confirmation" name="password_confirmation" label="Repite la contraseña" ::required="!f.id" autocomplete="new-password" />

            <div class="sheet-actions">
                <button type="button" class="btn btn-secondary" @click="abierto = false">Cancelar</button>
                <button type="submit" class="btn btn-primary" x-text="f.id ? 'Guardar cambios' : 'Crear usuario'">Guardar</button>
            </div>
        </form>
    </x-bottom-sheet>
</div>
@endsection
