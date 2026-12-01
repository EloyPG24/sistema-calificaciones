<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $tema->nombre_tema }}: Actividades</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            <div class="flex items-center justify-between mb-4">
                <a class="text-indigo-600" href="{{ route('grupos.show', $grupo->id) }}">Volver al grupo</a>
                <form method="GET" action="{{ route('grupos.temas.actividades.create', [$grupo, $tema]) }}">
                    <x-primary-button>Crear actividad</x-primary-button>
                </form>
            </div>
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2">Nombre</th>
                            <th class="p-2">Tipo</th>
                            <th class="p-2">Valor máximo</th>
                            <th class="p-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tema->actividades as $actividad)
                            <tr class="border-b">
                                <td class="p-2">{{ $actividad->nombre }}</td>
                                <td class="p-2">{{ $actividad->tipo_actividad }}</td>
                                <td class="p-2">{{ $actividad->valor_maximo }}</td>
                                <td class="flex flex-wrap gap-2 p-2">
                                    <a class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100" href="{{ route('grupos.temas.actividades.calificaciones.index', [$grupo, $tema, $actividad]) }}">Calificar</a>
                                    <a class="inline-flex items-center rounded-md bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100" href="{{ route('grupos.temas.actividades.edit', [$grupo, $tema, $actividad]) }}">Editar</a>
                                    <form method="POST" action="{{ route('grupos.temas.actividades.destroy', [$grupo, $tema, $actividad]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-700 hover:bg-red-100">Eliminar</button>
                                    </form>
                                    @if ($actividad->ponderaciones_count > 0)
                                        <span class="ml-1 text-lg font-bold text-emerald-600" title="Actividad calificada" aria-label="Actividad calificada">✓</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-4">No hay actividades.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
