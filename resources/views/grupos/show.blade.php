@extends('layouts.app')

@section('title', $grupo?->nombre ?? 'Sin grupo')

@section('content')
<div x-data="{ editar: @js($errors->hasAny(['nombre', 'color'])), agregar: @js($errors->has('personas')) }">
    <a href="{{ route('personas.index') }}" class="back-link"><x-icon name="back" size="18" /> Personas</a>

    <section class="group-head {{ $grupo ? 'g-'.$grupo->color : 'folder-none' }}">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h1>{{ $grupo?->nombre ?? 'Sin grupo' }}</h1>
                <p>{{ $totalPersonas }} {{ $totalPersonas === 1 ? 'persona' : 'personas' }}{{ $grupo ? '' : ' por organizar' }}</p>
            </div>
            @if ($grupo)
                <div class="flex shrink-0 -mr-2 -mt-1">
                    <button type="button" class="group-btn" @click="editar = true" aria-label="Editar grupo" title="Editar grupo"><x-icon name="edit" /></button>
                    @role('administradora')
                        <x-confirm :action="route('grupos.destroy', $grupo)" method="DELETE" title="Eliminar grupo" confirm="Eliminar grupo" label="Eliminar grupo" class="group-btn !border-0 !px-0 !text-white hover:!bg-black/20"
                            message="Solo se elimina la carpeta. Sus personas y consignaciones se conservan y quedan sin grupo."><x-icon name="trash" /></x-confirm>
                    @endrole
                </div>
            @endif
        </div>
        <dl>
            <div><dt>Consignado vigente</dt><dd class="money">@pesos($totalConsignado)</dd></div>
            <div><dt>Intereses</dt><dd class="money">@pesos($totalIntereses)</dd></div>
            <div><dt>Total</dt><dd class="money">@pesos($totalConsignado + $totalIntereses)</dd></div>
        </dl>
    </section>

    @if ($grupo)
        <div class="flex gap-2 my-4 sm:justify-end">
            <button type="button" class="btn btn-secondary flex-1 sm:flex-none" @click="agregar = true"><x-icon name="users" /> Agregar</button>
            <a href="{{ route('personas.create', ['grupo' => $grupo->id]) }}" class="btn btn-primary flex-1 sm:flex-none"><x-icon name="plus" /> Nueva persona</a>
        </div>
    @else
        <p class="text-muted my-4">Pulsa “Mover a un grupo”, elige a las personas y guárdalas en su carpeta.</p>
    @endif

    <livewire:buscar-persona :grupo="$grupo?->id ?? 'sin'" />

    @if ($grupo)
        <x-grupo-form show="editar" :grupo="$grupo" />

        <x-bottom-sheet show="agregar" :title="'Agregar a '.$grupo->nombre">
            <form method="POST" action="{{ route('grupos.personas', $grupo) }}" x-data="{ q: '', elegidas: [] }">
                @csrf
                @error('personas')
                    <p class="notice notice-danger mb-4">{{ $message }}</p>
                @enderror
                @if ($otras->isEmpty())
                    <p class="text-muted">Todas las personas activas ya están en este grupo.</p>
                @else
                    <div class="input-wrap mb-3">
                        <span class="lead"><x-icon name="search" size="20" /></span>
                        <input type="search" class="input" x-model="q" @keydown.enter.prevent placeholder="Nombre o cédula" aria-label="Buscar persona para agregar">
                    </div>
                    <div class="pick-list">
                        @foreach ($otras as $otra)
                            <label class="row cursor-pointer" data-texto="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($otra->nombre_completo.' '.$otra->cedula)) }}"
                                x-show="$el.dataset.texto.includes(q.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''))">
                                <input type="checkbox" class="check" name="personas[]" value="{{ $otra->id }}" x-model="elegidas">
                                <span class="row-main">
                                    <span class="row-title block">{{ $otra->nombre_completo }}</span>
                                    <span class="row-meta block">{{ $otra->cedula }}{{ $otra->grupo ? ' · ahora en '.$otra->grupo->nombre : '' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                <div class="sheet-actions">
                    <button type="button" class="btn btn-secondary" @click="agregar = false">Cancelar</button>
                    <button type="submit" class="btn btn-primary" :disabled="!elegidas.length" x-text="elegidas.length ? 'Agregar ' + elegidas.length : 'Agregar'">Agregar</button>
                </div>
            </form>
        </x-bottom-sheet>
    @endif
</div>
@endsection
