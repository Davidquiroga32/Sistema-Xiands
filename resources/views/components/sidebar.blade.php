@php
    $enlaces = [
        ['dashboard', 'dashboard', 'home', 'Inicio'],
        ['personas.index', ['personas.*', 'grupos.*'], 'users', 'Personas'],
        ['consignaciones.index', 'consignaciones.*', 'deposit', 'Consignaciones'],
        ['reportes.index', 'reportes.*', 'chart', 'Reportes'],
    ];

    if (Auth::user()->hasRole('administradora')) {
        $enlaces[] = ['users.index', 'users.*', 'shield', 'Usuarios'];
    }
@endphp

<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="block mb-8 px-2">
        <img src="/images/logo.png" alt="XIANDS" class="w-[148px] mx-auto">
    </a>

    <nav class="flex flex-col gap-1" aria-label="Principal">
        @foreach ($enlaces as [$ruta, $patron, $icono, $texto])
            <a href="{{ route($ruta) }}" class="side-link" @if (request()->routeIs($patron)) aria-current="page" @endif><x-icon :name="$icono" /> {{ $texto }}</a>
        @endforeach
    </nav>

    <div class="mt-auto pt-6 flex flex-col gap-1">
        <x-theme-toggle full />
        <a href="{{ route('profile.edit') }}" class="side-link" @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <x-icon name="user" /> <span class="truncate">{{ Auth::user()->name }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="side-link"><x-icon name="logout" /> Cerrar sesión</button>
        </form>
    </div>
</aside>
