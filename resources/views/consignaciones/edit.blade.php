@extends('layouts.app')

@section('title', 'Editar consignación')
@section('content_class', 'content-narrow')

@section('content')
    <x-page-header title="Editar consignación" :back="route('consignaciones.show', $consignacion)" back-label="Consignación" />

    <form method="POST" action="{{ route('consignaciones.update', $consignacion) }}" enctype="multipart/form-data" class="card card-pad">
        @csrf
        @method('PUT')
        @include('consignaciones._form')
        <x-comprobante-input :actual="$consignacion->comprobante_path" />
        <button type="submit" class="btn btn-primary btn-block sm:w-auto">Guardar cambios</button>
    </form>
@endsection
