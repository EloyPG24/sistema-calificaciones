<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Grupo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GrupoController extends Controller
{
    public function index(Request $request): View
    {
        $grupos = $request->user()->grupos()->withCount('alumnos')->latest()->get();

        return view('grupos.index', compact('grupos'));
    }

    public function create(): View
    {
        return view('grupos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['nombre_materia' => ['required', 'string', 'max:255']]);
        $grupo = $request->user()->grupos()->create($validated);

        return to_route('grupos.show', $grupo)->with('success', 'Grupo creado correctamente.');
    }

    public function show(Request $request, Grupo $grupo): View
    {
        $grupo = $this->ownedGroup($request, $grupo)
            ->load(['temas', 'alumnos' => fn ($query) => $query->orderBy('nombre_completo')]);

        return view('grupos.show', compact('grupo'));
    }

    public function inscribirAlumnos(Request $request, Grupo $grupo): View
    {
        $grupo = $this->ownedGroup($request, $grupo);
        $search = $request->string('search')->trim()->toString();
        $inscritos = $grupo->alumnos()->pluck('numero_control');
        $alumnos = Alumno::query()
            ->where('user_id', Auth::id())
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('numero_control', 'like', "%{$search}%")
                    ->orWhere('nombre_completo', 'like', "%{$search}%");
            }))
            ->whereNotIn('numero_control', $inscritos)->orderBy('nombre_completo')
            ->paginate(15)->withQueryString();

        return view('grupos.inscribir', compact('grupo', 'alumnos', 'search'));
    }

    public function guardarAlumnos(Request $request, Grupo $grupo): RedirectResponse
    {
        $grupo = $this->ownedGroup($request, $grupo);
        $validated = $request->validate([
            'alumnos' => ['array'],
            'alumnos.*' => [
                'string',
                Rule::exists('alumnos', 'numero_control')->where('user_id', Auth::id()),
            ],
        ]);
        $grupo->alumnos()->syncWithoutDetaching($validated['alumnos'] ?? []);

        return to_route('grupos.show', $grupo)->with('success', 'Alumnos inscritos correctamente.');
    }

    public function desinscibirAlumno(Request $request, Grupo $grupo, Alumno $alumno): RedirectResponse
    {
        $grupo = $this->ownedGroup($request, $grupo);
        $grupo->alumnos()->detach($alumno->getKey());

        return to_route('grupos.show', $grupo)->with('success', 'Alumno retirado del grupo.');
    }

    public function destroy(Request $request, Grupo $grupo): RedirectResponse
    {
        $this->ownedGroup($request, $grupo)->delete();

        return to_route('grupos.index')->with('success', 'Grupo eliminado correctamente.');
    }

    private function ownedGroup(Request $request, Grupo $grupo): Grupo
    {
        abort_unless($grupo->user_id === $request->user()->id, 404);

        return $grupo;
    }
}
