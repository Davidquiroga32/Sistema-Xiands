@extends('layouts.app')

@section('title', 'Personas')

@section('content')
    <div x-data="{ nuevoGrupo: @js($errors->hasAny(['nombre', 'color'])) }" @nuevo-grupo.window="nuevoGrupo = true">
        <x-page-header title="Personas">
            <button type="button" class="btn btn-secondary" @click="nuevoGrupo = true"><x-icon name="folder" /> Nuevo grupo</button>
            <a href="{{ route('personas.create') }}" class="btn btn-primary"><x-icon name="plus" /> Nueva persona</a>
        </x-page-header>

        <livewire:buscar-persona />

        <x-grupo-form show="nuevoGrupo" />
    </div>
@endsection
