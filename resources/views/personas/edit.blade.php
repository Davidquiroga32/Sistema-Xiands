@extends('layouts.app')

@section('title', 'Editar persona')
@section('content_class', 'content-narrow')

@section('content')
    <x-page-header title="Editar persona" :back="route('personas.show', $persona)" :back-label="$persona->nombre_completo" />

    <form method="POST" action="{{ route('personas.update', $persona) }}" class="card card-pad">
        @csrf
        @method('PUT')
        @include('personas._form')
        <button type="submit" class="btn btn-primary btn-block sm:w-auto">Guardar cambios</button>
    </form>
@endsection
