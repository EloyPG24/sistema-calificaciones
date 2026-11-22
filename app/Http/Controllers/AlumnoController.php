<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumnoController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $alumnos = Alumno::query()
            ->when($search, fn ($query) => $query->where('numero_control', 'like', "%{$search}%")
                ->orWhere('nombre_completo', 'like', "%{$search}%"))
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
            'numero_control' => ['required', 'string', 'max:255', 'unique:alumnos,numero_control'],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);
        Alumno::create($validated);

        return to_route('alumnos.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function edit(Alumno $alumno): View
    {
        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno): RedirectResponse
    {
        $validated = $request->validate([
            'numero_control' => ['required', 'string', 'max:255', 'unique:alumnos,numero_control,'.$alumno->getKey().',numero_control'],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'carrera' => ['required', 'string', 'max:255'],
        ]);
        $alumno->update($validated);

        return to_route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno): RedirectResponse
    {
        $alumno->delete();

        return to_route('alumnos.index')->with('success', 'Alumno eliminado correctamente.');
    }
}
