<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlumnoController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $alumnos = Alumno::query()
            ->where('user_id', Auth::id())
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('numero_control', 'like', "%{$search}%")
                    ->orWhere('nombre_completo', 'like', "%{$search}%");
            }))
            ->orderBy('nombre_completo')->paginate(15)->withQueryString();

        return view('alumnos.index', compact('alumnos', 'search'));
    }

    public function create(): View
    {
        return view('alumnos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'numero_control' => [
                'required',
                'string',
                'max:255',
                Rule::unique('alumnos', 'numero_control')->where('user_id', Auth::id()),
            ],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);
        Alumno::create([...$validated, 'user_id' => Auth::id()]);

        return to_route('alumnos.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function edit(Alumno $alumno): View
    {
        $this->ensureOwnedAlumno($alumno);

        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno): RedirectResponse
    {
        $this->ensureOwnedAlumno($alumno);

        $validated = $request->validate([
            'numero_control' => [
                'required',
                'string',
                'max:255',
                Rule::unique('alumnos', 'numero_control')
                    ->ignore($alumno->getKey())
                    ->where('user_id', Auth::id()),
            ],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);
        $alumno->update($validated);

        return to_route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno): RedirectResponse
    {
        $this->ensureOwnedAlumno($alumno);
        $alumno->delete();

        return to_route('alumnos.index')->with('success', 'Alumno eliminado correctamente.');
    }

    private function ensureOwnedAlumno(Alumno $alumno): void
    {
        abort_unless((int) $alumno->user_id === (int) Auth::id(), 403);
    }
}
