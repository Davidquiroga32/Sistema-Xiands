@extends('layouts.auth')

@section('content')
    <h1>Iniciar sesión</h1>
    <p class="page-sub mb-6">Sistema de gestión de consignaciones</p>

    @if (session('status'))
        <p class="notice notice-ok mb-5" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-field name="email" type="email" label="Correo electrónico" autocomplete="username" required autofocus />
        <x-password-input autocomplete="current-password" required />

        <div class="flex items-center justify-between gap-3 mb-5">
            <label class="inline-flex items-center gap-2.5 min-h-[44px] cursor-pointer"><input type="checkbox" class="check" name="remember"> Recordarme</label>
            <a href="{{ route('password.request') }}" class="text-link inline-flex items-center min-h-[44px]">Olvidé mi contraseña</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Entrar</button>
    </form>
@endsection
