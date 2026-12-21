@props(['estado'])

<span class="badge {{ $estado === 'vigente' ? 'badge-ok' : '' }}">{{ $estado === 'vigente' ? 'Vigente' : 'Finalizada' }}</span>
