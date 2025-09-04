@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-6 bg-white rounded-lg shadow-md mt-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Capacitación</h1>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('trainings.update', $training->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Nombre de la Capacitación</label>
            <input type="text" name="name" id="name" value="{{ old('name', $training->name) }}"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                   required>
        </div>

        <!-- Descripción -->
        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-medium mb-2">Descripción</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                      placeholder="Opcional">{{ old('description', $training->description) }}</textarea>
        </div>

        <!-- Fecha de inicio -->
        <div class="mb-4">
            <label for="start_date" class="block text-gray-700 font-medium mb-2">Fecha de Inicio</label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $training->start_date) }}"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                   required>
        </div>

        <!-- Fecha de término -->
        <div class="mb-6">
            <label for="end_date" class="block text-gray-700 font-medium mb-2">Fecha de Término</label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $training->end_date) }}"
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                   required>
        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('trainings.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
