<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Clase;
use App\Models\Grupo;
use App\Models\Tema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaseController extends Controller
{
    public function index(Request $request, Grupo $grupo, Tema $tema): View
    {
        $this->ownedTema($request, $grupo, $tema);

        return view('clases.index', ['grupo' => $grupo, 'tema' => $tema->load('clases')]);
    }

    public function create(Request $request, Grupo $grupo, Tema $tema): View
    {
        $this->ownedTema($request, $grupo, $tema);

        return view('clases.create', compact('grupo', 'tema'));
    }

    public function store(Request $request, Grupo $grupo, Tema $tema): RedirectResponse
    {
        $this->ownedTema($request, $grupo, $tema);
        $validated = $request->validate(['fecha' => ['required', 'date']]);
        $clase = $tema->clases()->create(['grupo_id' => $grupo->id, 'fecha' => $validated['fecha']]);

        return to_route('grupos.temas.clases.show', [$grupo, $tema, $clase])->with('success', 'Clase creada correctamente.');
    }

    public function show(Request $request, Grupo $grupo, Tema $tema, Clase $clase): View
    {
        $this->ownedClase($request, $grupo, $tema, $clase);
        $alumnos = $grupo->alumnos()->orderBy('nombre_completo')->get();
        $asistencias = $clase->asistencias()->pluck('asistio', 'alumno_id');

        return view('clases.show', compact('grupo', 'tema', 'clase', 'alumnos', 'asistencias'));
    }

    public function guardarAsistencia(Request $request, Grupo $grupo, Tema $tema, Clase $clase): RedirectResponse
    {
        $this->ownedClase($request, $grupo, $tema, $clase);
        $validated = $request->validate(['asistencias' => ['array'], 'asistencias.*' => ['boolean']]);
        $inscritos = $grupo->alumnos()->pluck('numero_control');
        foreach ($inscritos as $alumnoId) {
            Asistencia::updateOrCreate(
                ['clase_id' => $clase->id, 'alumno_id' => $alumnoId],
                ['asistio' => (bool) ($validated['asistencias'][$alumnoId] ?? false)],
            );
        }

        return to_route('grupos.temas.clases.show', [$grupo, $tema, $clase])->with('success', 'Asistencia guardada correctamente.');
    }

    private function ownedClase(Request $request, Grupo $grupo, Tema $tema, Clase $clase): void
    {
        $this->ownedTema($request, $grupo, $tema);
        abort_unless($clase->grupo_id === $grupo->id && $clase->tema_id === $tema->id, 404);
    }

    private function ownedTema(Request $request, Grupo $grupo, Tema $tema): void
    {
        abort_unless($grupo->user_id === $request->user()->id && $tema->grupo_id === $grupo->id, 404);
    }
}
