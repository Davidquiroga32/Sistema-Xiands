@extends('layouts.auth')

@section('content')
    <a href="{{ route('login') }}" class="back-link"><x-icon name="back" size="18" /> Iniciar sesión</a>
    <h1>Recuperar contraseña</h1>
    <p class="page-sub mb-6">Escribe tu correo y te enviaremos un enlace para crear una nueva.</p>

    @if (session('status'))
        <p class="notice notice-ok mb-5" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-field name="email" type="email" label="Correo electrónico" autocomplete="username" required autofocus />
        <button type="submit" class="btn btn-primary btn-block">Enviar enlace</button>
    </form>
@endsection
