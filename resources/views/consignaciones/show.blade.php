@extends('layouts.app')

@section('title', 'Consignación')

@section('content')
    @php
        $persona = $consignacion->persona;
        $esAdmin = Auth::user()->hasRole('administradora');
        $tasa = (float) ($persona?->tasa_interes ?: 5);
        $tieneInteres = $consignacion->interes_aplicado > 0;
        $vigente = $consignacion->estado === 'vigente';
    @endphp

    <x-page-header title="Consignación" :back="route('consignaciones.index')" back-label="Consignaciones">
        <a href="{{ route('consignaciones.edit', $consignacion) }}" class="btn btn-secondary"><x-icon name="edit" /> Editar</a>
        <form method="POST" action="{{ route('consignaciones.toggle-estado', $consignacion) }}">
            @csrf
            <button type="submit" class="btn {{ $vigente ? 'btn-primary' : 'btn-secondary' }}">{{ $vigente ? 'Marcar finalizada' : 'Volver a vigente' }}</button>
        </form>
    </x-page-header>

    <div class="grid gap-4 lg:grid-cols-[1.2fr_1fr] items-start">
        <div class="grid gap-4 min-w-0">
            <section class="card card-pad">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-muted">Valor consignado</p>
                    <x-estado-badge :estado="$consignacion->estado" />
                </div>
                <p class="font-headings font-semibold money text-4xl mt-1">@pesos($consignacion->valor_consignado)</p>

                <dl class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-line">
                    <div class="stat">
                        <dt>Interés{{ $tieneInteres && $consignacion->tasa_aplicada ? ' ('.str_replace('.', ',', (float) $consignacion->tasa_aplicada).'%)' : '' }}</dt>
                        <dd class="{{ $tieneInteres ? 'text-ok' : '' }}">
                            @if ($tieneInteres)
                                @pesos($consignacion->interes_aplicado)
                            @else
                                Sin aplicar
                            @endif
                        </dd>
                    </div>
                    <div class="stat">
                        <dt>Total</dt>
                        <dd>@pesos($consignacion->total_con_interes > 0 ? $consignacion->total_con_interes : $consignacion->valor_consignado)</dd>
                    </div>
                </dl>

                @if (! $tieneInteres && $esAdmin)
                    <form method="POST" action="{{ route('consignaciones.interes', $consignacion) }}" class="mt-5">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-block">Aplicar interés del {{ str_replace('.', ',', $tasa) }}%</button>
                    </form>
                @endif
            </section>

            @if ($consignacion->comprobante_path && $comprobanteUrl)
                <section class="card card-pad">
                    <h2 class="card-title">Comprobante</h2>
                    @if ($consignacion->comprobante_tipo === 'imagen')
                        <a href="{{ $comprobanteUrl }}" target="_blank" rel="noopener" class="block">
                            <img src="{{ $comprobanteUrl }}" alt="Comprobante de la consignación" class="w-full max-h-[520px] object-contain rounded-lg" loading="lazy">
                        </a>
                        <p class="hint">Toca la imagen para verla completa.</p>
                    @else
                        <a href="{{ $comprobanteUrl }}" target="_blank" rel="noopener" class="btn btn-secondary btn-block"><x-icon name="file" /> Ver documento PDF</a>
                    @endif
                </section>
            @endif
        </div>

        <div class="grid gap-4 min-w-0">
            @if ($persona)
                <a href="{{ route('personas.show', $persona) }}" class="card row row-hover">
                    <x-avatar :nombre="$persona->nombre_completo" />
                    <div class="row-main">
                        <div class="row-title">{{ $persona->nombre_completo }}</div>
                        <div class="row-meta">{{ $persona->cedula }}</div>
                    </div>
                    <x-icon name="chevron" size="18" class="text-faint" />
                </a>
            @endif

            <section class="card card-pad">
                <h2 class="card-title">Detalle</h2>
                <dl class="details">
                    <div><dt>Fecha</dt><dd>{{ $consignacion->fecha_consignacion->translatedFormat('d M Y') }}</dd></div>
                    <div><dt>Comprobante</dt><dd>{{ ['imagen' => 'Imagen', 'pdf' => 'PDF'][$consignacion->comprobante_tipo] ?? 'Sin comprobante' }}</dd></div>
                    @if ($consignacion->observacion)
                        <div><dt>Observación</dt><dd>{{ $consignacion->observacion }}</dd></div>
                    @endif
                    <div>
                        <dt>Registrada por</dt>
                        <dd>{{ $consignacion->creador?->name ?? '—' }}<br><span class="text-sm font-normal text-muted">{{ $consignacion->created_at->translatedFormat('d M Y, H:i') }}</span></dd>
                    </div>
                    @if ($consignacion->interes_aplicado_by)
                        <div>
                            <dt>Interés aplicado por</dt>
                            <dd>{{ $consignacion->interesAplicadoPor?->name ?? '—' }}<br><span class="text-sm font-normal text-muted">{{ $consignacion->interes_aplicado_at ? \Carbon\Carbon::parse($consignacion->interes_aplicado_at)->translatedFormat('d M Y, H:i') : '' }}</span></dd>
                        </div>
                    @endif
                </dl>
            </section>

            @if ($esAdmin)
                <x-confirm :action="route('consignaciones.destroy', $consignacion)" method="DELETE" title="Eliminar consignación"
                    message="Dejará de aparecer en los listados y totales, y su comprobante se borrará. No se puede deshacer desde la aplicación."
                    confirm="Eliminar" class="btn-block"><x-icon name="trash" /> Eliminar consignación</x-confirm>
            @endif
        </div>
    </div>
@endsection
