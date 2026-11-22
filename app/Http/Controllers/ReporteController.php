<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request, Grupo $grupo): View
    {
        abort_unless($grupo->user_id === $request->user()->id, 404);
        $grupo->load(['alumnos', 'temas.clases.asistencias', 'temas.actividades.ponderaciones']);
        $reportes = [];

        foreach ($grupo->alumnos as $alumno) {
            $unidades = [];
            foreach ($grupo->temas as $tema) {
                $clases = $tema->clases;
                $asistencias = $clases->sum(fn ($clase) => $clase->asistencias->where('alumno_id', $alumno->numero_control)->where('asistio', true)->count());
                $asistencia = $clases->count() ? ($asistencias / $clases->count()) * $tema->porcentaje_asistencia : 0;
                $tareas = $tema->actividades->where('tipo_actividad', '!=', 'Examen');
                $examenes = $tema->actividades->where('tipo_actividad', 'Examen');
                $actividades = $this->weightedComponent($tareas, $alumno->numero_control, $tema->porcentaje_actividades);
                $examen = $this->weightedComponent($examenes, $alumno->numero_control, $tema->porcentaje_examen);
                $unidades[] = [
                    'tema' => $tema,
                    'asistencia' => round($asistencia, 2),
                    'actividades' => round($actividades, 2),
                    'examen' => round($examen, 2),
                    'promedio' => round($asistencia + $actividades + $examen, 2),
                ];
            }
            $final = count($unidades) ? round(collect($unidades)->avg('promedio'), 2) : 0;
            $reportes[] = ['alumno' => $alumno, 'unidades' => $unidades, 'promedio_final' => $final, 'aprobado' => $final >= 70];
        }

        return view('reportes.index', compact('grupo', 'reportes'));
    }

    private function weightedComponent($activities, string $alumnoId, int $percentage): float
    {
        $possible = $activities->sum(fn ($activity) => (float) $activity->valor_maximo);
        $obtained = $activities->sum(fn ($activity) => (float) ($activity->ponderaciones->firstWhere('alumno_id', $alumnoId)?->puntos_obtenidos ?? 0));

        return $possible > 0 ? ($obtained / $possible) * $percentage : 0;
    }
}
