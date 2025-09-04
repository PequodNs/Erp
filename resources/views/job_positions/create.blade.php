@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Crear Posicion de Trabajo</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('job_positions.store') }}" method="POST">
        @csrf

        <!-- Name of the position -->
        <div class="mb-4">
            <label for="name_position" class="block text-gray-700 font-semibold mb-2">Nombre Posicion</label>
            <input type="text" name="name_position" id="name_position" required
                   class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('name_position') }}">
        </div>

        <!-- Optional description -->
        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Descripcion <span class="text-gray-400 text-sm">(opcional)</span></label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Describe la posicion de Trabajo...">{{ old('Descripcion') }}</textarea>
        </div>

        <!-- Action buttons -->
        <div class="flex justify-end">
            <a href="{{ route('create_employee') }}"
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 mr-2">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                Guardar
            </button>
        </div>
    </form>
</div>
@endsection