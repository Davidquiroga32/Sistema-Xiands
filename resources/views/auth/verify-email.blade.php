@extends('layouts.auth')

@section('content')
    <h1>Verifica tu correo</h1>
    <p class="page-sub mb-6">Abre el enlace que te enviamos por correo. Si no llegó, podemos enviarte otro.</p>

    @if (session('status') === 'verification-link-sent')
        <p class="notice notice-ok mb-5" role="status">Te enviamos un nuevo enlace de verificación.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-primary btn-block">Reenviar enlace</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-secondary btn-block">Cerrar sesión</button>
    </form>
@endsection
