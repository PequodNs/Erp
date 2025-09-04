@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Registrar Nuevo Empleado</h1>

    <form action="{{ route('employees.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf

        <!-- RUT -->
        <div class="mb-4">
            <label for="rut" class="block text-gray-700 font-semibold mb-2">RUT</label>
            <input type="text" name="rut" id="rut" required
                   class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Ej: 12.345.678-9">
        </div>

        <!-- Primer Nombre -->
        <div class="mb-4">
            <label for="first_name" class="block text-gray-700 font-semibold mb-2">Primer Nombre</label>
            <input type="text" name="first_name" id="first_name" required
                   class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Segundo Nombre -->
        <div class="mb-4">
            <label for="second_name" class="block text-gray-700 font-semibold mb-2">Segundo Nombre</label>
            <input type="text" name="second_name" id="second_name" required
                   class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Fecha de Ingreso -->
        <div class="mb-4">
            <label for="admission_date" class="block text-gray-700 font-semibold mb-2">Fecha de Ingreso</label>
            <input type="date" name="admission_date" id="admission_date" required
                   class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Selección de Puesto -->
        <div class="mb-4">
            <label for="id_position" class="block text-gray-700 font-semibold mb-2">Puesto de Trabajo</label>
            <select name="id_position" id="id_position" required
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" disabled selected>Selecciona un puesto</option>
                @foreach($positions as $position)
                    <option value="{{ $position->id_position }}">{{ $position->name_position }}</option>
                @endforeach
            </select>
            
            <div class="mt-2 text-sm text-gray-600">
                ¿No encuentras el puesto? 
                <a href="{{ route('create_job_positions') }}" class="text-blue-600 hover:underline">Crear nuevo puesto</a>
            </div>
            
        </div>

        <!-- Selección de Contrato -->
        <div class="mb-6">
            <label for="id_contract" class="block text-gray-700 font-semibold mb-2">Contrato</label>
            <select name="id_contract" id="id_contract" required
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" disabled selected>Selecciona un contrato</option>
                @foreach($contracts as $contract)
                    <option value="{{ $contract->id_contract }}">
                        {{ $contract->contract_type }} ({{ $contract->state }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Botón de envío -->
        <div class="flex justify-end space-x-2 pt-4">
            <a href="{{ route('indexHR') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                Cancelar
            </a>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-md transition duration-300">
                Registrar Empleado
            </button>
        </div>
    </form>
</div>
@endsection
