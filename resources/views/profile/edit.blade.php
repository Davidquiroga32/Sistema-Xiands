@extends('layouts.app')

@section('title', 'Mi cuenta')
@section('content_class', 'content-narrow')

@section('content')
    <x-page-header title="Mi cuenta" :subtitle="$user->hasRole('administradora') ? 'Administradora' : 'Secretaria'" />

    <div class="grid gap-4">
        @if ($user->hasRole('administradora'))
            <a href="{{ route('users.index') }}" class="card row row-hover lg:hidden">
                <span class="avatar"><x-icon name="shield" /></span>
                <div class="row-main">
                    <div class="row-title">Usuarios</div>
                    <div class="row-meta">Crear y administrar cuentas</div>
                </div>
                <x-icon name="chevron" size="18" class="text-faint" />
            </a>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="card card-pad">
            @csrf
            @method('PATCH')
            <h2 class="card-title">Datos personales</h2>
            <x-field name="name" label="Nombre" :value="$user->name" autocomplete="name" required />
            <x-field name="email" type="email" label="Correo electrónico" :value="$user->email" hint="Es el correo con el que inicias sesión." autocomplete="username" required />
            <button type="submit" class="btn btn-primary btn-block sm:w-auto">Guardar cambios</button>
        </form>

        @if ($user->hasRole('administradora'))
            <form method="POST" action="{{ route('password.update') }}" class="card card-pad">
                @csrf
                @method('PUT')
                <h2 class="card-title">Cambiar contraseña</h2>
                <x-password-input name="current_password" label="Contraseña actual" bag="updatePassword" autocomplete="current-password" required />
                <x-password-input name="password" label="Nueva contraseña" bag="updatePassword" hint="Mínimo 8 caracteres." autocomplete="new-password" required />
                <x-password-input name="password_confirmation" label="Repite la nueva contraseña" bag="updatePassword" autocomplete="new-password" required />
                <button type="submit" class="btn btn-primary btn-block sm:w-auto">Cambiar contraseña</button>
            </form>
        @else
            <p class="card card-pad text-muted">Para cambiar tu contraseña, pídeselo a una administradora.</p>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
            @csrf
            <button type="submit" class="btn btn-secondary btn-block"><x-icon name="logout" /> Cerrar sesión</button>
        </form>

        <section class="card card-pad" x-data="{ eliminar: @js($errors->userDeletion->any()) }">
            <h2 class="card-title !mb-1">Eliminar cuenta</h2>
            <p class="text-muted mb-4">Perderás el acceso de forma permanente.</p>
            <button type="button" class="btn btn-danger-soft" @click="eliminar = true">Eliminar mi cuenta</button>

            <x-bottom-sheet show="eliminar" title="Eliminar mi cuenta">
                <p class="text-muted mb-4">Escribe tu contraseña para confirmar. No se puede deshacer.</p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <x-password-input id="delete_password" bag="userDeletion" autocomplete="current-password" required />
                    <div class="sheet-actions">
                        <button type="button" class="btn btn-secondary" @click="eliminar = false">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </form>
            </x-bottom-sheet>
        </section>
    </div>
@endsection
