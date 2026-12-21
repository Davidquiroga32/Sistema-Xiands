<?php

use Livewire\Component;
use App\Models\Persona;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = 'activos';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function render()
    {
        $query = Persona::query();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('nombre_completo', 'like', '%' . $this->search . '%')
                  ->orWhere('cedula', 'like', '%' . $this->search . '%')
                  ->orWhere('direccion', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter === 'desactivados') {
            $query->onlyTrashed();
        } elseif ($this->filter === 'recientes') {
            $query->where('created_at', '>=', now()->subDays(8));
        }

        $query->withSum('consignaciones', 'valor_consignado')
            ->withCount('consignaciones');

        $personas = $query->latest()->paginate(12);

        return view('components.buscar-persona', [
            'personas' => $personas,
        ]);
    }
};
?>

<div>
    <div class="flex flex-col lg:flex-row gap-3 mb-3">
        <div class="input-wrap flex-1">
            <span class="lead"><x-icon name="search" size="20" /></span>
            <input type="search" class="input" wire:model.live.debounce.300ms="search" placeholder="Nombre, cédula o dirección" aria-label="Buscar personas">
        </div>
        <div class="segments" role="group" aria-label="Filtrar personas">
            @foreach (['activos' => 'Activas', 'recientes' => 'Últimos 8 días', 'desactivados' => 'Desactivadas'] as $valor => $texto)
                <button type="button" class="segment {{ $filter === $valor ? 'is-active' : '' }}" wire:click="setFilter('{{ $valor }}')" aria-pressed="{{ $filter === $valor ? 'true' : 'false' }}">{{ $texto }}</button>
            @endforeach
        </div>
    </div>

    <p class="text-sm text-muted mb-2" aria-live="polite">{{ $personas->total() }} {{ $personas->total() === 1 ? 'persona' : 'personas' }}</p>

    <div class="card rows" wire:loading.class="opacity-60" wire:target="search,setFilter">
        @forelse ($personas as $persona)
            <a href="{{ route('personas.show', $persona) }}" class="row" wire:key="persona-{{ $persona->id }}">
                <x-avatar :nombre="$persona->nombre_completo" />
                <div class="row-main">
                    <div class="row-title">{{ $persona->nombre_completo }}</div>
                    <div class="row-meta">{{ $persona->cedula }}<span class="lg:hidden">{{ $persona->direccion ? ' · '.$persona->direccion : '' }}</span></div>
                </div>
                <div class="hidden lg:block w-64 row-meta">{{ $persona->direccion ?: 'Sin dirección' }}</div>
                <div class="row-end lg:w-40">
                    <div class="money font-semibold">@pesos($persona->consignaciones_sum_valor_consignado ?? 0)</div>
                    <div class="text-sm text-muted">{{ $persona->consignaciones_count }} {{ $persona->consignaciones_count === 1 ? 'registro' : 'registros' }}</div>
                </div>
                <x-icon name="chevron" size="18" class="text-faint hidden sm:block" />
            </a>
        @empty
            <x-empty-state icon="users">
                @if ($search !== '')
                    <p>Nadie coincide con “{{ $search }}”.</p>
                    <button type="button" class="btn btn-secondary mt-4" wire:click="$set('search', '')">Borrar búsqueda</button>
                @elseif ($filter === 'activos')
                    <p>Aún no hay personas registradas.</p>
                    <a href="{{ route('personas.create') }}" class="btn btn-primary mt-4">Registrar la primera</a>
                @else
                    <p>No hay personas en este filtro.</p>
                @endif
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-4">{{ $personas->links() }}</div>
</div>
