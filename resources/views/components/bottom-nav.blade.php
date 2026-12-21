<nav class="bottom-nav" aria-label="Principal">
    <a href="{{ route('dashboard') }}" class="bottom-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="home" /> Inicio</a>
    <a href="{{ route('personas.index') }}" class="bottom-link" @if (request()->routeIs('personas.*', 'grupos.*')) aria-current="page" @endif><x-icon name="users" /> Personas</a>
    <a href="{{ route('consignaciones.create') }}" class="bottom-add" aria-label="Nueva consignación"><x-icon name="plus" size="26" /></a>
    <a href="{{ route('consignaciones.index') }}" class="bottom-link" @if (request()->routeIs('consignaciones.*')) aria-current="page" @endif><x-icon name="deposit" /> Consignaciones</a>
    <a href="{{ route('reportes.index') }}" class="bottom-link" @if (request()->routeIs('reportes.*')) aria-current="page" @endif><x-icon name="chart" /> Reportes</a>
</nav>
