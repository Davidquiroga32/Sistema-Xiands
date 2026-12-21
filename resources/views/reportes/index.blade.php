@extends('layouts.app')

@section('title', 'Reportes')

@php
    $eventos = [
        'created' => ['Creó', 'badge-ok'],
        'updated' => ['Editó', 'badge-primary'],
        'deleted' => ['Eliminó', 'badge-danger'],
        'restored' => ['Reactivó', 'badge-ok'],
    ];
    $campos = __('validation.attributes') + [
        'estado' => 'estado',
        'tasa_interes' => 'tasa de interés',
        'tasa_aplicada' => 'tasa aplicada',
        'interes_aplicado' => 'interés',
        'total_con_interes' => 'total con interés',
        'comprobante_tipo' => 'tipo de comprobante',
    ];
    unset($campos['persona_id']);
    $nombresGrupos = \App\Models\Grupo::pluck('nombre', 'id');
    $dinero = ['valor_consignado', 'interes_aplicado', 'total_con_interes'];
    $mostrar = function ($campo, $valor) use ($dinero, $nombresGrupos) {
        if ($valor === null || $valor === '') {
            return '—';
        }
        if ($campo === 'grupo_id') {
            return $nombresGrupos[$valor] ?? 'Grupo eliminado';
        }
        if (in_array($campo, $dinero)) {
            return '$ '.number_format((float) $valor, 0, ',', '.');
        }
        if (str_starts_with($campo, 'tasa')) {
            return (float) $valor.'%';
        }
        if (str_starts_with($campo, 'fecha')) {
            return \Carbon\Carbon::parse($valor)->translatedFormat('d M Y');
        }

        if ($campo === 'color') {
            return \App\Models\Grupo::COLORES[$valor] ?? $valor;
        }
        if (in_array($campo, ['estado', 'comprobante_tipo'])) {
            return $valor === 'pdf' ? 'PDF' : \Illuminate\Support\Str::ucfirst($valor);
        }

        return is_scalar($valor) ? (string) $valor : json_encode($valor, JSON_UNESCAPED_UNICODE);
    };
@endphp

@section('content')
    <x-page-header title="Reportes" subtitle="Descarga la información y revisa quién cambió qué." />

    <div class="grid gap-4 lg:grid-cols-[1fr_1.25fr] items-start">
        <div class="grid gap-4">
            <form method="GET" class="card card-pad" x-data="{ tipo: 'consignaciones' }">
                <h2 class="card-title">Descargar</h2>

                <div class="segments mb-4" role="radiogroup" aria-label="Tipo de reporte">
                    @foreach (['consignaciones' => 'Consignaciones', 'personas' => 'Personas'] as $valor => $texto)
                        <label class="segment" :class="tipo === '{{ $valor }}' && 'is-active'">
                            <input type="radio" name="tipo" value="{{ $valor }}" x-model="tipo" class="sr-only" @checked($loop->first)> {{ $texto }}
                        </label>
                    @endforeach
                </div>

                <fieldset class="grid grid-cols-2 gap-3" x-show="tipo === 'consignaciones'" :disabled="tipo !== 'consignaciones'">
                    <x-field name="fecha_desde" type="date" label="Desde" />
                    <x-field name="fecha_hasta" type="date" label="Hasta" />
                    <p class="hint col-span-2 !-mt-3 mb-4">Déjalas vacías para incluir todo.</p>
                </fieldset>

                <div class="grid grid-cols-2 gap-3">
                    <button type="submit" formaction="{{ route('reportes.pdf') }}" class="btn btn-secondary"><x-icon name="file" /> PDF</button>
                    <button type="submit" formaction="{{ route('reportes.excel') }}" class="btn btn-secondary"><x-icon name="table" /> Excel</button>
                </div>
            </form>

            <section class="card card-pad">
                <h2 class="card-title">Histórico</h2>
                <dl class="details">
                    <div><dt>Total consignado</dt><dd class="money">@pesos($totalConsignado)</dd></div>
                    <div><dt>Intereses</dt><dd class="money text-ok">@pesos($totalIntereses)</dd></div>
                    <div><dt>Consignaciones</dt><dd>{{ $totalConsignaciones }}</dd></div>
                    <div><dt>Con fecha de este mes</dt><dd>{{ $consignacionesMes }}</dd></div>
                    <div><dt>Personas activas</dt><dd>{{ $totalPersonas }}</dd></div>
                </dl>
                <p class="hint mt-3">Incluye vigentes y finalizadas.</p>
            </section>
        </div>

        <section class="card rows">
            <div class="card-pad border-b border-line">
                <h2 class="text-lg">Historial de cambios</h2>
                <p class="text-sm text-muted">Últimos {{ $auditoria->count() }} movimientos</p>
            </div>

            @forelse ($auditoria as $audit)
                @php
                    [$accion, $clase] = $eventos[$audit->event] ?? [$audit->event, ''];
                    $antes = $audit->old_values ?? [];
                    $despues = $audit->new_values ?? [];
                    $cambios = collect($campos)->only(array_keys($antes + $despues));
                    $cosa = ['Persona' => 'una persona', 'Consignacion' => 'una consignación', 'Grupo' => 'un grupo'][class_basename($audit->auditable_type)] ?? 'un registro';
                    $nombre = $despues['nombre_completo'] ?? $antes['nombre_completo'] ?? null;
                @endphp
                <details class="border-b border-line last:border-b-0 group">
                    <summary class="row row-hover !border-b-0 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                        <div class="row-main">
                            <div class="font-medium">{{ $audit->user?->name ?? 'Sistema' }} {{ mb_strtolower($accion) }} {{ $nombre ? 'a '.$nombre : $cosa }}{{ isset($despues['nombre']) || isset($antes['nombre']) ? ': '.($despues['nombre'] ?? $antes['nombre']) : '' }}</div>
                            <div class="row-meta">{{ $audit->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        <span class="badge {{ $clase }} hidden sm:inline-flex">{{ class_basename($audit->auditable_type) === 'Consignacion' ? 'Consignación' : class_basename($audit->auditable_type) }}</span>
                        <x-icon name="chevron" size="18" class="text-faint transition-transform group-open:rotate-90" />
                    </summary>
                    <dl class="details px-4 lg:px-6 pb-4 text-sm">
                        @forelse ($cambios as $campo => $etiqueta)
                            <div>
                                <dt>{{ \Illuminate\Support\Str::ucfirst($etiqueta) }}</dt>
                                <dd>
                                    @if ($audit->event === 'updated')
                                        <span class="font-normal text-muted">{{ $mostrar($campo, $antes[$campo] ?? null) }} →</span>
                                    @endif
                                    {{ $mostrar($campo, $despues[$campo] ?? ($audit->event === 'deleted' ? $antes[$campo] ?? null : null)) }}
                                </dd>
                            </div>
                        @empty
                            <div><dt>Sin más detalles</dt></div>
                        @endforelse
                    </dl>
                </details>
            @empty
                <x-empty-state icon="chart"><p>Aún no hay cambios registrados.</p></x-empty-state>
            @endforelse
        </section>
    </div>
@endsection
