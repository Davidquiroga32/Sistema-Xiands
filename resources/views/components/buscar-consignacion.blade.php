<?php

use Livewire\Component;
use App\Models\Consignacion;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $fechaDesde = '';
    public string $fechaHasta = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFechaDesde(): void
    {
        $this->resetPage();
    }

    public function updatingFechaHasta(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->fechaDesde = '';
        $this->fechaHasta = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Consignacion::with('persona');

        if (! empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('observacion', 'like', "%{$search}%")
                    ->orWhere('comprobante_tipo', 'like', "%{$search}%")
                    ->orWhereHas('persona', function ($q) use ($search) {
                        $q->where('nombre_completo', 'like', "%{$search}%")
                            ->orWhere('cedula', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($this->fechaDesde)) {
            $query->where('fecha_consignacion', '>=', $this->fechaDesde);
        }

        if (! empty($this->fechaHasta)) {
            $query->where('fecha_consignacion', '<=', $this->fechaHasta);
        }

        $consignaciones = $query->latest()->paginate(15);

        return view('components.buscar-consignacion', [
            'consignaciones' => $consignaciones,
        ]);
    }
};
?>

<div>
    <div class="grid grid-cols-2 lg:grid-cols-[1fr_180px_180px] gap-3 items-end mb-3">
        <div class="col-span-2 lg:col-span-1">
            <label class="label" for="buscar">Buscar</label>
            <div class="input-wrap">
                <span class="lead"><x-icon name="search" size="20" /></span>
                <input type="search" id="buscar" class="input" wire:model.live.debounce.300ms="search" placeholder="Persona, cédula u observación">
            </div>
        </div>
        <div>
            <label class="label" for="desde">Desde</label>
            <input type="date" id="desde" class="input" wire:model.live="fechaDesde">
        </div>
        <div>
            <label class="label" for="hasta">Hasta</label>
            <input type="date" id="hasta" class="input" wire:model.live="fechaHasta">
        </div>
    </div>

    <div class="flex items-center justify-between min-h-[44px]">
        <p class="text-sm text-muted" aria-live="polite">{{ $consignaciones->total() }} {{ $consignaciones->total() === 1 ? 'consignación' : 'consignaciones' }}</p>
        @if ($search || $fechaDesde || $fechaHasta)
            <button type="button" class="text-link min-h-[44px]" wire:click="clearFilters">Limpiar filtros</button>
        @endif
    </div>

    <div class="card rows" wire:loading.class="opacity-60">
        @forelse ($consignaciones as $consig)
            <x-consignacion-row :consig="$consig" wire:key="consig-{{ $consig->id }}" />
        @empty
            <x-empty-state icon="deposit">
                @if ($search || $fechaDesde || $fechaHasta)
                    <p>Ninguna consignación coincide con los filtros.</p>
                @else
                    <p>Aún no hay consignaciones.</p>
                    <a href="{{ route('consignaciones.create') }}" class="btn btn-primary mt-4">Registrar la primera</a>
                @endif
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-4">{{ $consignaciones->links() }}</div>
</div>
