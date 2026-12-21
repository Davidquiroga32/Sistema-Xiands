<?php

use App\Models\Grupo;
use App\Models\Persona;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    /** Carpeta abierta: id del grupo, 'sin' (personas sin grupo) o null en el catálogo. */
    #[Locked]
    public ?string $grupo = null;

    public string $search = '';

    #[Url(as: 'ver')]
    public string $filter = 'grupos';

    public bool $eligiendo = false;

    public array $elegidas = [];

    public string $destino = '';

    public function updatingSearch(): void
    {
        $this->reset('eligiendo', 'elegidas');
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->reset('eligiendo', 'elegidas');
        $this->resetPage();
    }

    public function elegir(): void
    {
        $this->eligiendo = ! $this->eligiendo;
        $this->reset('elegidas', 'destino');
        $this->resetValidation();
    }

    public function mover()
    {
        $this->validate([
            'elegidas' => ['required', 'array'],
            'destino' => ['required', $this->destino === 'sin' ? 'string' : 'exists:grupos,id'],
        ], [
            'elegidas.required' => 'Elige al menos una persona.',
            'destino.*' => 'Elige a qué grupo moverlas.',
        ]);

        // Una por una para que cada cambio quede en el historial.
        $personas = Persona::whereIn('id', $this->elegidas)->get();
        $personas->each->update(['grupo_id' => $this->destino === 'sin' ? null : $this->destino]);

        $cuantas = $personas->count() === 1 ? '1 persona movida' : $personas->count().' personas movidas';
        session()->flash('success', $cuantas.' a '.($this->destino === 'sin' ? 'Sin grupo' : Grupo::find($this->destino)->nombre).'.');

        return $this->redirect(match ($this->grupo) {
            null => route('personas.index', ['ver' => $this->filter]),
            'sin' => route('grupos.sin-grupo'),
            default => route('grupos.show', $this->grupo),
        });
    }

    public function render()
    {
        $catalogo = $this->grupo === null && $this->filter === 'grupos' && trim($this->search) === '';

        return view('components.buscar-persona', $catalogo ? $this->catalogo() : $this->lista());
    }

    private function catalogo(): array
    {
        $sinGrupo = Persona::whereNull('grupo_id')->latest()
            ->withSum(['consignaciones as total_vigente' => fn ($q) => $q->vigente()], 'valor_consignado')
            ->get();

        return [
            'catalogo' => true,
            'carpetas' => Grupo::withCount('personas')
                ->withSum(['consignaciones as total_vigente' => fn ($q) => $q->vigente()], 'valor_consignado')
                ->with(['personas' => fn ($q) => $q->latest()->limit(2)])
                ->orderBy('nombre')
                ->get(),
            'sinGrupo' => $sinGrupo,
        ];
    }

    private function lista(): array
    {
        $query = Persona::query();
        $busqueda = trim($this->search);

        if ($busqueda !== '') {
            $query->where(fn ($q) => $q
                ->where('nombre_completo', 'like', "%{$busqueda}%")
                ->orWhere('cedula', 'like', "%{$busqueda}%")
                ->orWhere('direccion', 'like', "%{$busqueda}%"));
        }

        if ($this->grupo !== null) {
            $query->where('grupo_id', $this->grupo === 'sin' ? null : $this->grupo);
        } elseif ($this->filter === 'desactivados') {
            $query->onlyTrashed();
        } elseif ($this->filter === 'recientes') {
            $query->where('created_at', '>=', now()->subDays(8));
        }

        return [
            'catalogo' => false,
            'personas' => $query->with('grupo')
                ->withSum(['consignaciones as total_vigente' => fn ($q) => $q->vigente()], 'valor_consignado')
                ->withCount(['consignaciones as vigentes' => fn ($q) => $q->vigente()])
                ->latest()->paginate(12),
            'grupos' => $this->eligiendo ? Grupo::orderBy('nombre')->get() : collect(),
        ];
    }
};
?>

<div>
    <div class="flex flex-col lg:flex-row lg:items-center gap-3 mb-3">
        <div class="input-wrap flex-1">
            <span class="lead"><x-icon name="search" size="20" /></span>
            <input type="search" class="input" wire:model.live.debounce.300ms="search" placeholder="Nombre, cédula o dirección" aria-label="{{ $grupo === null ? 'Buscar en todas las personas' : 'Buscar en este grupo' }}">
        </div>
        @if ($grupo === null)
            <div class="segments" role="group" aria-label="Ver personas">
                @foreach (['grupos' => 'Grupos', 'todas' => 'Todas', 'recientes' => 'Recientes', 'desactivados' => 'Desactivadas'] as $valor => $texto)
                    <button type="button" class="segment {{ $filter === $valor ? 'is-active' : '' }}" wire:click="setFilter('{{ $valor }}')" aria-pressed="{{ $filter === $valor ? 'true' : 'false' }}">{{ $texto }}</button>
                @endforeach
            </div>
        @endif
    </div>

    @if ($catalogo)
        <div class="folders" wire:key="catalogo">
            @foreach ($carpetas as $carpeta)
                <x-carpeta wire:key="grupo-{{ $carpeta->id }}" :href="route('grupos.show', $carpeta)" :nombre="$carpeta->nombre" :color="$carpeta->color"
                    :cantidad="$carpeta->personas_count" :total="$carpeta->total_vigente" :fichas="$carpeta->personas->pluck('nombre_completo')" />
            @endforeach

            @if ($sinGrupo->isNotEmpty())
                <x-carpeta wire:key="sin-grupo" :href="route('grupos.sin-grupo')" nombre="Sin grupo"
                    :cantidad="$sinGrupo->count()" :total="$sinGrupo->sum('total_vigente')" :fichas="$sinGrupo->pluck('nombre_completo')" />
            @endif

            @if ($carpetas->isEmpty())
                <button type="button" class="folder-new" wire:key="primer-grupo" x-on:click="$dispatch('nuevo-grupo')">
                    <x-icon name="plus" size="28" />
                    <span class="font-semibold">Crea tu primer grupo</span>
                    <span class="text-sm text-muted">Por ciudad, por ruta o como prefieras.</span>
                </button>
            @endif
        </div>
    @else
        <div wire:key="lista">
            <div class="flex items-center justify-between min-h-[44px] mb-1">
                <p class="text-sm text-muted" aria-live="polite">{{ $personas->total() }} {{ $personas->total() === 1 ? 'persona' : 'personas' }}{{ $grupo === null && $filter === 'recientes' ? ' en los últimos 8 días' : '' }}</p>
                @if ($personas->total() > 0 && ($grupo !== null || $filter !== 'desactivados'))
                    <button type="button" class="text-link min-h-[44px]" wire:click="elegir">{{ $eligiendo ? 'Cancelar' : 'Mover a un grupo' }}</button>
                @endif
            </div>

            <div class="card rows" wire:loading.class="opacity-60" wire:target="search,setFilter">
                @forelse ($personas as $persona)
                    @php $etiqueta = $eligiendo ? 'label' : 'a'; @endphp
                    <{{ $etiqueta }} @if (! $eligiendo) href="{{ route('personas.show', $persona) }}" @endif class="row row-hover cursor-pointer" wire:key="persona-{{ $etiqueta }}-{{ $persona->id }}">
                        @if ($eligiendo)
                            <input type="checkbox" class="check" wire:model.live="elegidas" value="{{ $persona->id }}">
                        @endif
                        <x-avatar :nombre="$persona->nombre_completo" class="{{ $eligiendo ? '!hidden sm:!flex' : '' }}" />
                        <div class="row-main">
                            <div class="row-title">{{ $persona->nombre_completo }}</div>
                            <div class="row-meta">{{ $persona->cedula }}<span class="lg:hidden">{{ $persona->direccion ? ' · '.$persona->direccion : '' }}</span></div>
                            @if ($grupo === null && $persona->grupo)
                                <span class="group-tag mt-1 lg:hidden g-{{ $persona->grupo->color }}">{{ $persona->grupo->nombre }}</span>
                            @endif
                        </div>
                        @if ($grupo === null)
                            <div class="hidden lg:block w-40">
                                @if ($persona->grupo)
                                    <span class="group-tag g-{{ $persona->grupo->color }}">{{ $persona->grupo->nombre }}</span>
                                @else
                                    <span class="row-meta">Sin grupo</span>
                                @endif
                            </div>
                        @endif
                        <div class="hidden lg:block w-56 row-meta">{{ $persona->direccion ?: 'Sin dirección' }}</div>
                        <div class="row-end lg:w-36">
                            <div class="money font-semibold">@pesos($persona->total_vigente ?? 0)</div>
                            <div class="text-sm text-muted">{{ $persona->vigentes }} {{ $persona->vigentes === 1 ? 'vigente' : 'vigentes' }}</div>
                        </div>
                        @unless ($eligiendo)
                            <x-icon name="chevron" size="18" class="text-faint hidden sm:block" />
                        @endunless
                    </{{ $etiqueta }}>
                @empty
                    <x-empty-state icon="users">
                        @if ($search !== '')
                            <p>Nadie coincide con “{{ $search }}”{{ $grupo === null ? '' : ' en este grupo' }}.</p>
                            <button type="button" class="btn btn-secondary mt-4" wire:click="$set('search', '')">Borrar búsqueda</button>
                        @elseif ($grupo === 'sin')
                            <p>Todas las personas ya tienen grupo.</p>
                        @elseif ($grupo !== null)
                            <p>Esta carpeta está vacía. Agrega personas que ya existen o registra una nueva.</p>
                        @elseif ($filter === 'todas')
                            <p>Aún no hay personas registradas.</p>
                            <a href="{{ route('personas.create') }}" class="btn btn-primary mt-4">Registrar la primera</a>
                        @else
                            <p>No hay personas en este filtro.</p>
                        @endif
                    </x-empty-state>
                @endforelse
            </div>

            <div class="mt-4">{{ $personas->links() }}</div>

            @if ($eligiendo)
                <form wire:submit="mover" class="card p-3 mt-3 sticky bottom-[calc(var(--nav-h)+0.75rem)] lg:bottom-4" style="box-shadow:var(--shadow-lg)">
                    <div class="flex items-center gap-2">
                        <span class="hidden sm:block flex-1 pl-1">{{ count($elegidas) }} {{ count($elegidas) === 1 ? 'elegida' : 'elegidas' }}</span>
                        <select class="input pr-10 flex-1 min-w-0 sm:max-w-xs" wire:model="destino" aria-label="Mover a">
                            <option value="">Mover a…</option>
                            @foreach ($grupos as $opcion)
                                @if ($opcion->id !== $grupo)
                                    <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                                @endif
                            @endforeach
                            @if ($grupo !== 'sin')
                                <option value="sin">Sin grupo</option>
                            @endif
                        </select>
                        <button type="submit" class="btn btn-primary">Mover {{ count($elegidas) ?: '' }}</button>
                    </div>
                    @if ($errors->any())
                        <p class="error" role="alert">{{ $errors->first() }}</p>
                    @endif
                </form>
            @endif
        </div>
    @endif
</div>
