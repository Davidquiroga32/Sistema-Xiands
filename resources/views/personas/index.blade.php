@extends('layouts.app')

@section('title', 'Personas')

@section('content')
    <x-page-header title="Personas">
        <a href="{{ route('personas.create') }}" class="btn btn-primary"><x-icon name="plus" /> Nueva persona</a>
    </x-page-header>

    <livewire:buscar-persona />
@endsection
