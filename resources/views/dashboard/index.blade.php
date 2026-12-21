@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <x-page-header :title="'Hola, '.\Illuminate\Support\Str::before(Auth::user()->name, ' ')" subtitle="Resumen de las consignaciones vigentes.">
        <a href="{{ route('personas.create') }}" class="btn btn-secondary"><x-icon name="users" /> Nueva persona</a>
        <a href="{{ route('consignaciones.create') }}" class="btn btn-primary hidden sm:inline-flex"><x-icon name="plus" /> Nueva consignación</a>
    </x-page-header>

    <div class="grid gap-4 lg:grid-cols-[1.15fr_1fr] mb-6">
        <section class="card card-pad">
            <p class="text-muted">Total vigente con intereses</p>
            <p class="font-headings font-semibold money text-4xl lg:text-5xl mt-1">@pesos($totalConsignado + $totalIntereses)</p>
            <dl class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-line">
                <div class="stat"><dt>Consignado</dt><dd>@pesos($totalConsignado)</dd></div>
                <div class="stat"><dt>Intereses</dt><dd class="text-ok">@pesos($totalIntereses)</dd></div>
            </dl>
        </section>

        <section class="card card-pad">
            <dl class="grid grid-cols-2 gap-x-4 gap-y-5">
                <div class="stat"><dt>Personas activas</dt><dd>{{ $totalPersonas }}</dd></div>
                <div class="stat"><dt>Consignaciones vigentes</dt><dd>{{ $totalConsignaciones }}</dd></div>
                <div class="stat"><dt>Con fecha de hoy</dt><dd>{{ $hoy }}</dd></div>
                <div class="stat"><dt>Este mes</dt><dd>{{ $mesActual }} <span class="extra">{{ $mesAnterior }} el mes pasado</span></dd></div>
            </dl>
        </section>
    </div>

    <div class="flex items-center justify-between mb-2">
        <h2 class="text-xl">Últimas consignaciones</h2>
        <a href="{{ route('consignaciones.index') }}" class="text-link inline-flex items-center min-h-[44px]">Ver todas</a>
    </div>

    <div class="card rows">
        @forelse ($ultimasConsignaciones as $consig)
            <x-consignacion-row :consig="$consig" />
        @empty
            <x-empty-state icon="deposit">
                <p>Aún no hay consignaciones.</p>
                <a href="{{ route('consignaciones.create') }}" class="btn btn-primary mt-4">Registrar la primera</a>
            </x-empty-state>
        @endforelse
    </div>
@endsection
