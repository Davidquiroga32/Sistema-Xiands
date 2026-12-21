{{-- Carpeta del catálogo. `fichas` son los nombres que asoman; sin `color` es la carpeta de personas sin grupo. --}}
@props(['href', 'nombre', 'color' => null, 'cantidad', 'total', 'fichas' => []])

<a href="{{ $href }}" {{ $attributes->class(['folder', $color ? 'g-'.$color : 'folder-none']) }}>
    <span class="folder-back"></span>
    @foreach (collect($fichas)->take(2)->reverse() as $ficha)
        <span class="folder-paper" aria-hidden="true">{{ $ficha }}</span>
    @endforeach
    <span class="folder-front">
        <span class="folder-name">{{ $nombre }}</span>
        <span class="folder-info">
            <span>{{ $cantidad }} {{ $cantidad === 1 ? 'persona' : 'personas' }}</span>
            <span class="money font-semibold">@pesos($total ?? 0)</span>
        </span>
    </span>
</a>
