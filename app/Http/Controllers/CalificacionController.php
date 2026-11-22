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
        $calificaciones = $actividad->ponderaciones()->pluck('puntos_obtenidos', 'alumno_id');

        return view('calificaciones.index', compact('grupo', 'tema', 'actividad', 'alumnos', 'calificaciones'));
    }

    public function store(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): RedirectResponse
    {
        $this->ownedActividad($request, $grupo, $tema, $actividad);
        $validator = Validator::make($request->all(), ['calificaciones' => ['array'], 'calificaciones.*' => ['nullable', 'numeric', 'min:0']]);
        $validator->after(function ($validator) use ($request, $actividad) {
            $inscritos = $actividad->tema->grupo->alumnos()->pluck('numero_control')->all();
            foreach ($request->input('calificaciones', []) as $alumnoId => $points) {
                if (! in_array($alumnoId, $inscritos, true)) {
                    $validator->errors()->add("calificaciones.{$alumnoId}", 'El alumno no pertenece a este grupo.');
                    continue;
                }
                if ($points !== null && $points !== '' && (float) $points > (float) $actividad->valor_maximo) {
                    $validator->errors()->add("calificaciones.{$alumnoId}", "La calificación no puede superar {$actividad->valor_maximo}.");
                }
            }
        });
        $validated = $validator->validate();

        foreach ($validated['calificaciones'] ?? [] as $alumnoId => $points) {
            Ponderacion::updateOrCreate(
                ['actividad_id' => $actividad->id, 'alumno_id' => $alumnoId],
                ['puntos_obtenidos' => $points === '' ? null : $points],
            );
        }

        return redirect()->route('grupos.temas.actividades.index', ['grupo' => $grupo->id, 'tema' => $tema->id])
            ->with('success', 'Guardado correctamente.');
    }

    private function ownedActividad(Request $request, Grupo $grupo, Tema $tema, Actividad $actividad): void
    {
        abort_unless($grupo->user_id === $request->user()->id
            && $tema->grupo_id === $grupo->id
            && $actividad->tema_id === $tema->id, 404);
    }
}
