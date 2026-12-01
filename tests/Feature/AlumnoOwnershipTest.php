<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlumnoOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_and_search_only_show_the_authenticated_users_students(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Alumno::create([
            'user_id' => $user->id,
            'numero_control' => '1001',
            'nombre_completo' => 'Estudiante propio',
            'carrera' => 'Ingeniería',
        ]);
        Alumno::create([
            'user_id' => $otherUser->id,
            'numero_control' => '2001',
            'nombre_completo' => 'Estudiante ajeno',
            'carrera' => 'Ingeniería',
        ]);

        $this->actingAs($user)
            ->get(route('alumnos.index', ['search' => 'Estudiante ajeno']))
            ->assertOk()
            ->assertDontSee('2001');
    }

    public function test_created_students_are_assigned_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('alumnos.store'), [
                'numero_control' => '1001',
                'nombre_completo' => 'Estudiante nuevo',
                'carrera' => 'Ingeniería',
            ])
            ->assertRedirect(route('alumnos.index'));

        $this->assertDatabaseHas('alumnos', [
            'numero_control' => '1001',
            'user_id' => $user->id,
        ]);
    }

    public function test_students_owned_by_another_user_cannot_be_edited_updated_or_deleted(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $alumno = Alumno::create([
            'user_id' => $otherUser->id,
            'numero_control' => '2001',
            'nombre_completo' => 'Estudiante ajeno',
            'carrera' => 'Ingeniería',
        ]);

        $this->actingAs($user)
            ->get(route('alumnos.edit', $alumno))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('alumnos.update', $alumno), [
                'numero_control' => $alumno->numero_control,
                'nombre_completo' => 'Nombre modificado',
                'carrera' => 'Ingeniería',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('alumnos.destroy', $alumno))
            ->assertForbidden();

        $this->assertDatabaseHas('alumnos', ['numero_control' => '2001']);
    }

    public function test_group_enrollment_only_lists_and_accepts_owned_students(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $grupo = Grupo::create(['user_id' => $user->id, 'nombre_materia' => 'Matemáticas']);
        $ownedAlumno = Alumno::create([
            'user_id' => $user->id,
            'numero_control' => '1001',
            'nombre_completo' => 'Estudiante propio',
            'carrera' => 'Ingeniería',
        ]);
        $otherAlumno = Alumno::create([
            'user_id' => $otherUser->id,
            'numero_control' => '2001',
            'nombre_completo' => 'Estudiante ajeno',
            'carrera' => 'Ingeniería',
        ]);

        $this->actingAs($user)
            ->get(route('grupos.inscribir', $grupo))
            ->assertOk()
            ->assertSee('Estudiante propio')
            ->assertDontSee('Estudiante ajeno');

        $this->actingAs($user)
            ->post(route('grupos.inscribir.store', $grupo), [
                'alumnos' => [$ownedAlumno->numero_control],
            ])
            ->assertRedirect(route('grupos.show', $grupo));

        $this->assertDatabaseHas('alumno_grupo', [
            'grupo_id' => $grupo->id,
            'alumno_numero_control' => $ownedAlumno->numero_control,
        ]);

        $this->actingAs($user)
            ->post(route('grupos.inscribir.store', $grupo), [
                'alumnos' => [$otherAlumno->numero_control],
            ])
            ->assertSessionHasErrors('alumnos.0');

        $this->assertDatabaseMissing('alumno_grupo', [
            'grupo_id' => $grupo->id,
            'alumno_numero_control' => $otherAlumno->numero_control,
        ]);
    }
}
