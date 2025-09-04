@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Crear Nueva Capacitación</h1>

    @if ($errors->any())
        <div class="mb-6 bg-red-100 text-red-700 p-4 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('trainings.store') }}" method="POST">
        @csrf

        <!-- Nombre de la capacitación -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Nombre de la capacitación</label>
            <input type="text" name="name" id="name"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('name') }}" required>
        </div>

        <!-- Descripción -->
        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Descripción</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Descripción opcional">{{ old('description') }}</textarea>
        </div>

        <!-- Fecha de inicio -->
        <div class="mb-4">
            <label for="start_date" class="block text-gray-700 font-semibold mb-2">Fecha de inicio</label>
            <input type="date" name="start_date" id="start_date"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('start_date') }}" required>
        </div>

        <!-- Fecha de término -->
        <div class="mb-6">
            <label for="end_date" class="block text-gray-700 font-semibold mb-2">Fecha de término</label>
            <input type="date" name="end_date" id="end_date"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('end_date') }}" required>
        </div>

        <!-- Botones -->
        <div class="flex justify-end">
            <a href="{{ route('trainings.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 mr-2">Cancelar</a>

            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                Crear Capacitación
            </button>
        </div>
    </form>
</div>
@endsection