@extends('layouts.auth')

@section('content')
    <h1>Crear nueva contraseña</h1>
    <p class="page-sub mb-6">Elige una que no uses en otro sitio.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" label="Correo electrónico" :value="$request->email" autocomplete="username" required />
        <x-password-input label="Nueva contraseña" hint="Mínimo 8 caracteres." autocomplete="new-password" required autofocus />
        <x-password-input name="password_confirmation" label="Repite la contraseña" autocomplete="new-password" required />
        <button type="submit" class="btn btn-primary btn-block">Guardar contraseña</button>
    </form>
@endsection
