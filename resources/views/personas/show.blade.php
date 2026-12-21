@extends('layouts.app')

@section('title', $persona->nombre_completo)

@section('content')
@php
    $activa = ! $persona->deleted_at;
    $esAdmin = Auth::user()->hasRole('administradora');
    $maximo = max(1, $meses->max('valor'));
    $abreviar = fn ($v) => match (true) {
        $v >= 1000000 => str_replace('.', ',', (string) round($v / 1000000, 1)).' M',
        $v >= 1000 => number_format($v / 1000, 0, ',', '.').' mil',
        $v > 0 => number_format($v, 0, ',', '.'),
        default => '',
    };
    $errorEnNueva = $errors->hasAny(['persona_id', 'valor_consignado', 'fecha_consignacion', 'comprobante', 'observacion']);
@endphp

<div x-data="{ tab: 'consignaciones', nueva: @js($errorEnNueva) }">
    <a href="{{ $persona->grupo ? route('grupos.show', $persona->grupo) : route('personas.index') }}" class="back-link"><x-icon name="back" size="18" /> {{ $persona->grupo?->nombre ?? 'Personas' }}</a>

    <div class="page-head">
        <div class="flex items-center gap-4 min-w-0">
            <x-avatar :nombre="$persona->nombre_completo" class="avatar-lg" />
            <div class="min-w-0">
                <h1>{{ $persona->nombre_completo }}</h1>
                <p class="page-sub flex flex-wrap items-center gap-x-2 gap-y-1">{{ $persona->cedula }} <span class="badge {{ $activa ? 'badge-ok' : '' }}">{{ $activa ? 'Activa' : 'Desactivada' }}</span>
                    @if ($persona->grupo)
                        <span class="group-tag g-{{ $persona->grupo->color }}">{{ $persona->grupo->nombre }}</span>
                    @endif
                </p>
            </div>
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <a href="{{ route('personas.edit', $persona) }}" class="btn btn-secondary flex-1"><x-icon name="edit" /> Editar</a>
            @if ($activa)
                <button type="button" class="btn btn-primary flex-1" @click="nueva = true"><x-icon name="plus" /> Consignación</button>
            @endif
        </div>
    </div>

    <section class="card card-pad mb-4">
        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat"><dt>Consignado vigente</dt><dd>@pesos($totalConsignado)</dd></div>
            <div class="stat"><dt>Intereses</dt><dd class="text-ok">@pesos($totalIntereses)</dd></div>
            <div class="stat"><dt>Total</dt><dd>@pesos($totalConsignado + $totalIntereses)</dd></div>
            <div class="stat"><dt>Vigentes</dt><dd>{{ $numeroConsignaciones }}</dd></div>
        </dl>
    </section>

    {{-- En móvil se navega por pestañas; en escritorio se ve todo a la vez --}}
    <div class="segments mb-4 lg:hidden" role="group" aria-label="Secciones">
        <button type="button" class="segment" :class="tab === 'consignaciones' && 'is-active'" @click="tab = 'consignaciones'">Consignaciones</button>
        <button type="button" class="segment" :class="tab === 'datos' && 'is-active'" @click="tab = 'datos'">Datos</button>
        <button type="button" class="segment" :class="tab === 'interes' && 'is-active'" @click="tab = 'interes'">Interés</button>
    </div>

    <div class="grid lg:gap-4 lg:grid-cols-[1.35fr_1fr] items-start">
        {{-- Consignaciones --}}
        <section class="lg:!block min-w-0" x-show="tab === 'consignaciones'" x-data="{ elegidas: [] }">
            <form method="POST" action="{{ route('personas.cambiar-estado', $persona) }}">
                @csrf
                <div class="card rows">
                    @forelse ($consignaciones as $consig)
                        <div class="row row-hover !py-0 !pl-1">
                            <label class="flex items-center justify-center self-stretch w-12 cursor-pointer">
                                <input type="checkbox" class="check" name="ids[]" value="{{ $consig->id }}" x-model="elegidas" aria-label="Elegir consignación del {{ $consig->fecha_consignacion->translatedFormat('d M Y') }}">
                            </label>
                            <a href="{{ route('consignaciones.show', $consig) }}" class="flex flex-1 items-center gap-3 min-w-0 py-3">
                                <div class="row-main">
                                    <div class="font-semibold money">@pesos($consig->valor_consignado)</div>
                                    <div class="row-meta">{{ $consig->fecha_consignacion->translatedFormat('d M Y') }}{{ $consig->observacion ? ' · '.$consig->observacion : '' }}</div>
                                </div>
                                <div class="row-end">
                                    <x-estado-badge :estado="$consig->estado" />
                                    @if ($consig->interes_aplicado > 0)
                                        <div class="money text-ok text-sm mt-1">+@pesos($consig->interes_aplicado)</div>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @empty
                        <x-empty-state icon="deposit"><p>Esta persona aún no tiene consignaciones.</p></x-empty-state>
                    @endforelse
                </div>

                <div x-show="elegidas.length" x-cloak class="card p-3 mt-3 flex items-center gap-2 sticky bottom-[calc(var(--nav-h)+0.75rem)] lg:bottom-4" style="box-shadow:var(--shadow-lg)">
                    <span class="flex-1 pl-1" x-text="elegidas.length + (elegidas.length === 1 ? ' elegida' : ' elegidas')"></span>
                    <button type="submit" name="estado" value="vigente" class="btn btn-secondary">Vigente</button>
                    <button type="submit" name="estado" value="finalizada" class="btn btn-primary">Finalizar</button>
                </div>
            </form>

            <div class="mt-4">{{ $consignaciones->links() }}</div>
        </section>

        <div class="grid lg:gap-4 min-w-0">
            {{-- Datos --}}
            <section class="card card-pad lg:!block" x-show="tab === 'datos'" x-cloak>
                <h2 class="card-title">Datos</h2>
                <dl class="details">
                    <div>
                        <dt>Teléfono</dt>
                        <dd>
                            @if ($persona->numero_telefono)
                                <a class="text-link" href="tel:{{ preg_replace('/[^\d+]/', '', $persona->numero_telefono) }}">{{ $persona->numero_telefono }}</a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>Correo</dt>
                        <dd>
                            @if ($persona->correo_electronico)
                                <a class="text-link" href="mailto:{{ $persona->correo_electronico }}">{{ $persona->correo_electronico }}</a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div><dt>Dirección</dt><dd>{{ $persona->direccion ?: '—' }}</dd></div>
                    <div><dt>Codeudor</dt><dd>{{ $persona->nombre_codeudor ?: '—' }}</dd></div>
                    <div><dt>Registrada</dt><dd>{{ $persona->created_at->translatedFormat('d M Y') }}</dd></div>
                </dl>

                @if ($esAdmin)
                    <div class="mt-5">
                        @if ($activa)
                            <x-confirm :action="route('personas.deactivate', $persona)" title="Desactivar persona" confirm="Desactivar" class="btn-block"
                                message="Saldrá del listado de personas activas. Sus consignaciones se conservan y puedes reactivarla cuando quieras.">Desactivar persona</x-confirm>
                        @else
                            <form method="POST" action="{{ route('personas.restore', $persona) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-block">Reactivar persona</button>
                            </form>
                        @endif
                    </div>
                @endif
            </section>

            {{-- Interés y movimiento --}}
            <div class="lg:!block min-w-0" x-show="tab === 'interes'" x-cloak>
                @if ($esAdmin)
                    <form method="POST" action="{{ route('personas.interes-batch', $persona) }}" class="card card-pad mb-4" x-data="{ tasa: {{ (float) ($persona->tasa_interes ?: 5) }} }">
                        @csrf
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg"><label for="tasa">Tasa de interés</label></h2>
                            <output for="tasa" class="font-headings text-2xl font-semibold text-primary" x-text="String(tasa).replace('.', ',') + '%'"></output>
                        </div>
                        <input type="range" id="tasa" name="tasa" min="0.5" max="{{ max(10, (float) $persona->tasa_interes) }}" step="0.5" x-model.number="tasa" class="w-full h-11 cursor-pointer" style="accent-color:var(--primary)">

                        <p class="text-muted text-sm mb-3">Se recalcula el interés de las consignaciones vigentes en estas fechas. Déjalas vacías para incluirlas todas.</p>
                        <div class="grid grid-cols-2 gap-3">
                            <x-field name="fecha_desde" type="date" label="Desde" />
                            <x-field name="fecha_hasta" type="date" label="Hasta" />
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Guardar y aplicar interés</button>
                    </form>
                @endif

                <section class="card card-pad">
                    <h2 class="card-title">Consignado por mes</h2>
                    <div class="bars">
                        @foreach ($meses as $mes)
                            <div class="bar-col" title="{{ $mes['nombre'] }}: @pesos($mes['valor'])">
                                <span class="bar-val">{{ $abreviar($mes['valor']) }}</span>
                                <span class="bar {{ $mes['valor'] > 0 ? '' : 'bar-empty' }}" style="height:{{ round($mes['valor'] / $maximo * 72) }}%"></span>
                                <span class="bar-lbl">{{ $mes['corto'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>

    @if ($activa)
        <x-bottom-sheet show="nueva" title="Nueva consignación">
            <form method="POST" action="{{ route('consignaciones.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="persona_id" value="{{ $persona->id }}">
                <x-money-input name="valor_consignado" label="Valor consignado" required />
                <x-field name="fecha_consignacion" type="date" label="Fecha" :value="now()->format('Y-m-d')" required />
                <x-comprobante-input />
                <x-field name="observacion" label="Observación" optional />
                <div class="sheet-actions">
                    <button type="button" class="btn btn-secondary" @click="nueva = false">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </x-bottom-sheet>
    @endif
</div>
@endsection
