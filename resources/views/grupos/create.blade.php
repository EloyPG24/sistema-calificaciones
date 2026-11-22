<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Crear grupo</h2></x-slot><div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg"><form method="POST" action="{{ route('grupos.store') }}" class="space-y-4">@csrf
    <div><x-input-label for="nombre_materia" value="Nombre de la materia" /><x-text-input id="nombre_materia" name="nombre_materia" class="mt-1 block w-full" value="{{ old('nombre_materia') }}" required /><x-input-error :messages="$errors->get('nombre_materia')" class="mt-2" /></div>
    <x-primary-button>Crear grupo</x-primary-button><a class="ml-3 text-gray-600" href="{{ route('grupos.index') }}">Cancelar</a>
</form></div></div></div></x-app-layout>
