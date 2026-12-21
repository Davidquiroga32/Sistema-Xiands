@extends('layouts.app')

@section('title', 'Nueva persona')
@section('content_class', 'content-narrow')

@section('content')
    <x-page-header title="Nueva persona" :back="route('personas.index')" back-label="Personas" />

    <form method="POST" action="{{ route('personas.store') }}" class="card card-pad">
        @csrf
        @include('personas._form')
        <button type="submit" class="btn btn-primary btn-block sm:w-auto">Guardar persona</button>
    </form>
@endsection
