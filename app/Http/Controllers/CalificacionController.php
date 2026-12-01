<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Grupo;
use App\Models\Ponderacion;
use App\Models\Tema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CalificacionController extends Controller
{
    public function index(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): View
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);
        $alumnos = $grupo->alumnos()->orderBy('nombre_completo')->get();
        $calificacionesExistentes = $actividad->ponderaciones()->pluck('puntos_obtenidos', 'alumno_id')->all();

        return view('calificaciones.index', compact('grupo', 'tema', 'actividad', 'alumnos', 'calificacionesExistentes'));
    }

    public function store(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): RedirectResponse
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);
        $validator = Validator::make($request->all(), [
            'calificaciones' => ['array'],
            'calificaciones.*' => ['nullable', 'numeric', 'min:0', 'max:'.$actividad->valor_maximo],
        ]);
        $validator->after(function ($validator) use ($request, $grupo) {
            $inscritos = $grupo->alumnos()
                ->pluck('alumnos.numero_control')
                ->map(fn ($numeroControl) => (string) $numeroControl)
                ->all();

            foreach ((array) $request->input('calificaciones', []) as $alumnoId => $points) {
                if (! in_array((string) $alumnoId, $inscritos, true)) {
                    $validator->errors()->add("calificaciones.{$alumnoId}", 'El alumno no pertenece a este grupo.');
                }
            }
        });
        $validated = $validator->validate();

        foreach ($validated['calificaciones'] ?? [] as $alumnoId => $points) {
            Ponderacion::updateOrCreate(
                ['actividad_id' => $actividad->id, 'alumno_id' => (string) $alumnoId],
                ['puntos_obtenidos' => $points === '' ? null : $points],
            );
        }

        return back()->with('success', 'Guardado');
    }

    private function ownedActividad(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): void
    {
        abort_unless($grupo->user_id === $request->user()->id
            && $tema->grupo_id === $grupo->id
            && $actividad->tema_id === $tema->id, 404);
    }
}
