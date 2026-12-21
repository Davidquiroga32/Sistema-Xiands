@extends('layouts.app')

@section('title', 'Consignaciones')

@section('content')
    <x-page-header title="Consignaciones">
        <a href="{{ route('consignaciones.create') }}" class="btn btn-primary hidden sm:inline-flex"><x-icon name="plus" /> Nueva consignación</a>
    </x-page-header>

    <livewire:buscar-consignacion />
@endsection
