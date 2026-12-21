<?php

namespace App\Http\Controllers;

use App\Http\Requests\GrupoRequest;
use App\Models\Consignacion;
use App\Models\Grupo;
use App\Models\Persona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GrupoController extends Controller
{
    public function store(GrupoRequest $request): RedirectResponse
    {
        $grupo = Grupo::create([...$request->validated(), 'created_by' => auth()->id()]);

        return redirect()->route('grupos.show', $grupo)->with('success', 'Grupo creado. Ahora agrega a las personas.');
    }

    public function show(Grupo $grupo): View
    {
        return $this->carpeta($grupo);
    }

    /** Personas que todavía no están en ningún grupo. */
    public function sinGrupo(): View
    {
        return $this->carpeta(null);
    }

    public function update(GrupoRequest $request, Grupo $grupo): RedirectResponse
    {
        $grupo->update($request->validated());

        return redirect()->route('grupos.show', $grupo)->with('success', 'Grupo actualizado.');
    }

    /** Solo borra la carpeta: la llave foránea deja a sus personas sin grupo. */
    public function destroy(Grupo $grupo): RedirectResponse
    {
        $grupo->delete();

        return redirect()->route('personas.index')->with('success', 'Grupo eliminado. Sus personas quedaron sin grupo.');
    }

    public function agregarPersonas(Request $request, Grupo $grupo): RedirectResponse
    {
        $datos = $request->validate([
            'personas' => ['required', 'array'],
            'personas.*' => ['string'],
        ], ['personas.required' => 'Elige al menos una persona.']);

        // Una por una para que cada cambio quede en el historial.
        $personas = Persona::whereIn('id', $datos['personas'])->get();
        $personas->each->update(['grupo_id' => $grupo->id]);

        return redirect()->route('grupos.show', $grupo)->with('success', $personas->count() === 1
            ? '1 persona agregada al grupo.'
            : $personas->count().' personas agregadas al grupo.');
    }

    private function carpeta(?Grupo $grupo): View
    {
        $personas = Persona::where('grupo_id', $grupo?->id);
        $vigentes = Consignacion::vigente()->whereIn('persona_id', (clone $personas)->select('id'));

        return view('grupos.show', [
            'grupo' => $grupo,
            'totalPersonas' => $personas->count(),
            'totalConsignado' => (clone $vigentes)->sum('valor_consignado'),
            'totalIntereses' => (clone $vigentes)->sum('interes_aplicado'),
            'otras' => $grupo
                ? Persona::with('grupo')->where(fn ($q) => $q->whereNull('grupo_id')->orWhere('grupo_id', '!=', $grupo->id))->orderBy('nombre_completo')->get()
                : collect(),
        ]);
    }
}
