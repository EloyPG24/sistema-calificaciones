<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis grupos</h2></x-slot><div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    @if (session('success')) <div class="mb-4 rounded bg-green-100 p-4 text-green-800">{{ session('success') }}</div> @endif
    <div class="mb-4 text-right"><a href="{{ route('grupos.create') }}"><x-primary-button>Nuevo grupo</x-primary-button></a></div><div class="grid gap-4 md:grid-cols-2">
    @forelse ($grupos as $grupo)<div class="bg-white p-6 shadow-sm sm:rounded-lg"><h3 class="text-lg font-semibold">{{ $grupo->nombre_materia }}</h3><p class="mt-2 text-gray-600">{{ $grupo->alumnos_count }} alumnos inscritos</p><div class="mt-4 flex gap-3"><a class="text-indigo-600" href="{{ route('grupos.show', $grupo) }}">Abrir</a><form method="POST" action="{{ route('grupos.destroy', $grupo) }}" onsubmit="return confirm('¿Eliminar este grupo?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form></div></div>@empty<div class="bg-white p-6 shadow-sm sm:rounded-lg">No tienes grupos creados.</div>@endforelse
    </div></div></div>
</x-app-layout>
