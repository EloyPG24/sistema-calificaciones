<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Calificaciones: {{ $actividad->nombre }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-4">
                <a class="text-indigo-600" href="{{ route('grupos.temas.actividades.index', [$grupo, $tema]) }}">Volver a actividades</a>
                <span class="text-base font-bold text-gray-900">Puntaje máximo: {{ $actividad->valor_maximo }} pts</span>
            </div>

            <form method="POST" action="{{ route('grupos.temas.actividades.calificaciones.store', [$grupo, $tema, $actividad]) }}">
                @csrf
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700" role="alert">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="p-2">Número</th>
                                <th class="p-2">Alumno</th>
                                <th class="p-2">Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnos as $alumno)
                                <tr class="border-b">
                                    <td class="p-2">{{ $alumno->numero_control }}</td>
                                    <td class="p-2">{{ $alumno->nombre_completo }}</td>
                                    <td class="p-2">
                                        <div class="flex items-center gap-2">
                                            <x-text-input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                max="{{ $actividad->valor_maximo }}"
                                                name="calificaciones[{{ $alumno->numero_control }}]"
                                                value="{{ old('calificaciones.' . $alumno->numero_control, $calificacionesExistentes[$alumno->numero_control] ?? '') }}"
                                            />
                                            @if (isset($calificacionesExistentes[$alumno->numero_control]))
                                                <span class="font-bold text-emerald-600" aria-label="Calificación guardada">✓</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <x-primary-button type="submit" class="mt-4">GUARDAR CALIFICACIONES</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div
            id="grade-saved-notification"
            class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-white shadow-lg transition-opacity duration-300"
            role="status"
            aria-live="polite"
        >
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.003l-3.75-3.75a1 1 0 1 1 1.414-1.414l3.04 3.043 6.543-6.6a1 1 0 0 1 1.417-.006Z" clip-rule="evenodd" />
            </svg>
            <span>Guardado</span>
        </div>
        <script>
            const gradeSavedNotification = document.getElementById('grade-saved-notification');
            if (gradeSavedNotification) {
                window.setTimeout(() => {
                    gradeSavedNotification.classList.add('opacity-0');
                    window.setTimeout(() => gradeSavedNotification.remove(), 300);
                }, 3000);
            }
        </script>
    @endif
</x-app-layout>
