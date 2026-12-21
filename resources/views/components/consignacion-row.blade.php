@props(['consig'])

<a href="{{ route('consignaciones.show', $consig) }}" {{ $attributes->merge(['class' => 'row']) }}>
    <x-avatar :nombre="$consig->persona?->nombre_completo ?? '?'" class="hidden sm:flex" />
    <div class="row-main">
        <div class="row-title">{{ $consig->persona?->nombre_completo ?? 'Persona desactivada' }}</div>
        <div class="row-meta">{{ $consig->fecha_consignacion->translatedFormat('d M Y') }}{{ $consig->observacion ? ' · '.$consig->observacion : '' }}</div>
    </div>
    @if ($consig->estado !== 'vigente')
        <span class="hidden sm:inline-flex"><x-estado-badge :estado="$consig->estado" /></span>
    @endif
    <div class="row-end">
        <div class="money font-semibold">@pesos($consig->valor_consignado)</div>
        @if ($consig->interes_aplicado > 0)
            <div class="money text-ok text-sm">+@pesos($consig->interes_aplicado)</div>
        @endif
        @if ($consig->estado !== 'vigente')
            <div class="text-sm text-muted sm:hidden">Finalizada</div>
        @endif
    </div>
    <x-icon name="chevron" size="18" class="text-faint hidden sm:block" />
</a>
