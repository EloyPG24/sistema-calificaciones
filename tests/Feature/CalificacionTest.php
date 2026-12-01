<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\Ponderacion;
use App\Models\Tema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalificacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_grades_are_persisted_and_return_to_the_grade_entry_screen(): void
    {
        ['user' => $user, 'grupo' => $grupo, 'tema' => $tema, 'actividad' => $actividad, 'alumno' => $alumno] = $this->createCalificacionContext();
        $indexUrl = route('grupos.temas.actividades.calificaciones.index', [$grupo, $tema, $actividad]);

        $this->actingAs($user)
            ->from($indexUrl)
            ->post(route('grupos.temas.actividades.calificaciones.store', [$grupo, $tema, $actividad]), [
                'calificaciones' => [$alumno->numero_control => '8.50'],
            ])
            ->assertRedirect($indexUrl)
            ->assertSessionHas('success', 'Guardado');

        $this->assertDatabaseHas('ponderacion_actividades', [
            'actividad_id' => $actividad->id,
            'alumno_id' => $alumno->numero_control,
            'puntos_obtenidos' => '8.50',
        ]);

        $this->actingAs($user)
            ->get($indexUrl)
            ->assertOk()
            ->assertSee('type="submit"', false)
            ->assertSee('GUARDAR CALIFICACIONES')
            ->assertSee('value="8.50"', false)
            ->assertSee('Puntaje máximo: 10.00 pts')
            ->assertSee('✓')
            ->assertSee('Guardado');
    }

    public function test_grades_above_the_activity_maximum_are_rejected(): void
    {
        ['user' => $user, 'grupo' => $grupo, 'tema' => $tema, 'actividad' => $actividad, 'alumno' => $alumno] = $this->createCalificacionContext();
        $indexUrl = route('grupos.temas.actividades.calificaciones.index', [$grupo, $tema, $actividad]);

        $this->actingAs($user)
            ->from($indexUrl)
            ->post(route('grupos.temas.actividades.calificaciones.store', [$grupo, $tema, $actividad]), [
                'calificaciones' => [$alumno->numero_control => '10.01'],
            ])
            ->assertRedirect($indexUrl)
            ->assertSessionHasErrors("calificaciones.{$alumno->numero_control}");

        $this->actingAs($user)
            ->get($indexUrl)
            ->assertOk()
            ->assertSee('bg-red-50', false);

        $this->assertDatabaseMissing('ponderacion_actividades', [
            'actividad_id' => $actividad->id,
            'alumno_id' => $alumno->numero_control,
        ]);
    }

    public function test_activity_list_marks_activities_with_assigned_grades(): void
    {
        ['user' => $user, 'grupo' => $grupo, 'tema' => $tema, 'actividad' => $actividad, 'alumno' => $alumno] = $this->createCalificacionContext();
        Ponderacion::create([
            'actividad_id' => $actividad->id,
            'alumno_id' => $alumno->numero_control,
            'puntos_obtenidos' => null,
        ]);
        $indexUrl = route('grupos.temas.actividades.index', [$grupo, $tema]);

        $this->actingAs($user)
            ->get($indexUrl)
            ->assertOk()
            ->assertDontSee('title="Actividad calificada"', false);

        Ponderacion::where('actividad_id', $actividad->id)
            ->where('alumno_id', $alumno->numero_control)
            ->update(['puntos_obtenidos' => '5.00']);

        $this->actingAs($user)
            ->get($indexUrl)
            ->assertOk()
            ->assertSee('title="Actividad calificada"', false);
    }

    private function createCalificacionContext(): array
    {
        $user = User::factory()->create();
        $grupo = Grupo::create(['user_id' => $user->id, 'nombre_materia' => 'Matemáticas']);
        $tema = Tema::create(['grupo_id' => $grupo->id, 'nombre_tema' => 'Unidad 1']);
        $actividad = Actividad::create([
            'tema_id' => $tema->id,
            'nombre' => 'Examen',
            'tipo_actividad' => 'Examen',
            'valor_maximo' => 10,
        ]);
        $alumno = Alumno::create([
            'numero_control' => '1001',
            'nombre_completo' => 'Alumno de prueba',
            'carrera' => 'Ingeniería',
        ]);
        $grupo->alumnos()->attach($alumno->numero_control);

        return compact('user', 'grupo', 'tema', 'actividad', 'alumno');
    }
}
