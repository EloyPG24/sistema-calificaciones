<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Registrar alumno</h2></x-slot><div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg"><form method="POST" action="{{ route('alumnos.store') }}" class="space-y-4">@csrf
    @include('alumnos._form')
    <x-primary-button>Guardar</x-primary-button><a class="ml-3 text-gray-600" href="{{ route('alumnos.index') }}">Cancelar</a>
</form></div></div></div></x-app-layout>
