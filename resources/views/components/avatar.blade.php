@props(['nombre'])

@php
    $palabras = preg_split('/\s+/', trim($nombre));
    $iniciales = mb_strtoupper(mb_substr($palabras[0] ?? '', 0, 1).mb_substr($palabras[1] ?? '', 0, 1));
@endphp

<span {{ $attributes->merge(['class' => 'avatar']) }} aria-hidden="true">{{ $iniciales }}</span>
