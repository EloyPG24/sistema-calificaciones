<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Tema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemaController extends Controller
{
    public function index(Request $request, Grupo $grupo): View
    {
        $grupo = $this->ownedGroup($request, $grupo);

        return view('temas.index', ['grupo' => $grupo->load('temas')]);
    }

    public function create(Request $request, Grupo $grupo): View
    {
        return view('temas.create', ['grupo' => $this->ownedGroup($request, $grupo)]);
    }

    public function store(Request $request, Grupo $grupo): RedirectResponse
    {
        $grupo = $this->ownedGroup($request, $grupo);
        $validated = $request->validate([
            'nombre_tema' => ['required', 'string', 'max:255'],
            'porcentaje_asistencia' => ['required', 'integer', 'min:0', 'max:100'],
            'porcentaje_actividades' => ['required', 'integer', 'min:0', 'max:100'],
            'porcentaje_examen' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
        if (array_sum(array_slice($validated, 1)) !== 100) {
            return back()->withErrors(['porcentajes' => 'Los porcentajes deben sumar exactamente 100.'])->withInput();
        }
        $grupo->temas()->create($validated);

        return redirect()->route('grupos.show', $grupo->id)->with('success', 'Unidad guardada correctamente.');
    }

    public function edit(Request $request, Grupo $grupo, Tema $tema): View
    {
        $this->ownedTema($request, $grupo, $tema);

        return view('temas.edit', compact('grupo', 'tema'));
    }

    public function update(Request $request, Grupo $grupo, Tema $tema): RedirectResponse
    {
        $this->ownedTema($request, $grupo, $tema);
        $validated = $request->validate([
            'nombre_tema' => ['required', 'string', 'max:255'],
            'porcentaje_asistencia' => ['required', 'integer', 'min:0', 'max:100'],
            'porcentaje_actividades' => ['required', 'integer', 'min:0', 'max:100'],
            'porcentaje_examen' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
        if (array_sum(array_slice($validated, 1)) !== 100) {
            return back()->withErrors(['porcentajes' => 'Los porcentajes deben sumar exactamente 100.'])->withInput();
        }
        $tema->update($validated);

        return redirect()->route('grupos.show', $grupo->id)->with('success', 'Unidad guardada correctamente.');
    }

    public function destroy(Request $request, Grupo $grupo, Tema $tema): RedirectResponse
    {
        $this->ownedTema($request, $grupo, $tema);
        $tema->delete();

        return to_route('grupos.temas.index', $grupo)->with('success', 'Tema eliminado correctamente.');
    }

    private function ownedTema(Request $request, Grupo $grupo, Tema $tema): void
    {
        $this->ownedGroup($request, $grupo);
        abort_unless($tema->grupo_id === $grupo->id, 404);
    }

    private function ownedGroup(Request $request, Grupo $grupo): Grupo
    {
        abort_unless($grupo->user_id === $request->user()->id, 404);

        return $grupo;
    }
}
