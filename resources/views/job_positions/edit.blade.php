@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Job Position</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('job_positions.update', ['job_position' => $jobPosition->id_position]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Seleccionar un puesto existente -->
        <div class="mb-4">
            <label for="id_position" class="block text-gray-700 font-medium mb-2">Selecciona un puesto existente</label>
            <select name="id_position" id="id_position"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Ninguno --</option>
                @foreach ($allPositions as $position)
                    <option value="{{ $position->id_position }}"
                        {{ old('id_position') == $position->id_position ? 'selected' : '' }}>
                        {{ $position->name_position }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- O ingresar uno nuevo -->
        <div class="mb-4">
            <label for="name_position" class="block text-gray-700 font-medium mb-2">O ingresa un nuevo nombre</label>
            <input type="text" name="name_position" id="name_position"
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('name_position', $jobPosition->name_position) }}">
        </div>

        <!-- Descripción -->
        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-medium mb-2">Descripción</label>
            <textarea name="description" id="description" rows="4"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Opcional">{{ old('description', $jobPosition->description) }}</textarea>
        </div>

        <!-- Botones -->
        <div class="flex justify-end">
            <a href="{{ route('indexHR') }}"
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 mr-2">Cancelar</a>

            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
