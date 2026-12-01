<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Grupo;
use App\Models\Tema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActividadController extends Controller
{
    public function index(Request $request, Grupo $grupo, Tema $tema): View
    {
        $this->ownedTema($request, $grupo, $tema);
        $tema->load([
            'actividades' => fn ($query) => $query->withCount([
                'ponderaciones' => fn ($query) => $query->whereNotNull('puntos_obtenidos'),
            ]),
        ]);

        return view('actividades.index', compact('grupo', 'tema'));
    }

    public function create(Request $request, Grupo $grupo, Tema $tema): View
    {
        $this->ownedTema($request, $grupo, $tema);

        return view('actividades.create', compact('grupo', 'tema'));
    }

    public function store(Request $request, Grupo $grupo, Tema $tema): RedirectResponse
    {
        $this->ownedTema($request, $grupo, $tema);
        $tema->actividades()->create($this->validated($request));

        return redirect()->route('grupos.temas.actividades.index', ['grupo' => $grupo->id, 'tema' => $tema->id])
            ->with('success', 'Guardado correctamente.');
    }

    public function edit(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): View
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);

        return view('actividades.edit', compact('grupo', 'tema', 'actividad'));
    }

    public function update(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): RedirectResponse
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);
        $actividad->update($this->validated($request));

        return redirect()->route('grupos.temas.actividades.index', ['grupo' => $grupo->id, 'tema' => $tema->id])
            ->with('success', 'Guardado correctamente.');
    }

    public function destroy(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): RedirectResponse
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);
        $actividad->delete();

        return to_route('grupos.temas.actividades.index', [$grupo, $tema])->with('success', 'Actividad eliminada correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_actividad' => ['required', 'in:Examen,Tarea,Exposición'],
            'valor_maximo' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ]);
    }

    private function ownedActividad(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): void
    {
        $this->ownedTema($request, $grupo, $tema);
        abort_unless($actividad->tema_id === $tema->id, 404);
    }

    private function ownedTema(Request $request, Grupo $grupo, Tema $tema): void
    {
        abort_unless($grupo->user_id === $request->user()->id && $tema->grupo_id === $grupo->id, 404);
    }
}
