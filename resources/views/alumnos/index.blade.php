<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo de alumnos</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success')) <div class="mb-4 rounded bg-green-100 p-4 text-green-800">{{ session('success') }}</div> @endif
        <div class="mb-4 flex items-center justify-between"><form method="GET" class="flex gap-2"><x-text-input name="search" value="{{ $search }}" placeholder="Número de control o nombre" /><x-primary-button>Buscar</x-primary-button></form><a href="{{ route('alumnos.create') }}"><x-primary-button>Nuevo alumno</x-primary-button></a></div>
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div class="overflow-x-auto p-6"><table class="w-full text-left text-sm"><thead><tr class="border-b"><th class="p-2">Número de control</th><th class="p-2">Nombre</th><th class="p-2">Carrera</th><th class="p-2">Acciones</th></tr></thead><tbody>
        @forelse ($alumnos as $alumno)<tr class="border-b"><td class="p-2">{{ $alumno->numero_control }}</td><td class="p-2">{{ $alumno->nombre_completo }}</td><td class="p-2">{{ $alumno->carrera }}</td><td class="flex gap-2 p-2"><a class="text-indigo-600" href="{{ route('alumnos.edit', $alumno) }}">Editar</a><form method="POST" action="{{ route('alumnos.destroy', $alumno) }}" onsubmit="return confirm('¿Eliminar este alumno?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form></td></tr>@empty<tr><td colspan="4" class="p-4">No hay alumnos registrados.</td></tr>@endforelse
        </tbody></table><div class="mt-4">{{ $alumnos->links() }}</div></div></div>
    </div></div>
</x-app-layout>
