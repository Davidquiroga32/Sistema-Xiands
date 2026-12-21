@extends('layouts.auth')

@section('content')
    <h1>Confirma tu contraseña</h1>
    <p class="page-sub mb-6">Es una zona protegida. Escribe tu contraseña para continuar.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <x-password-input autocomplete="current-password" required autofocus />
        <button type="submit" class="btn btn-primary btn-block">Confirmar</button>
    </form>
@endsection
