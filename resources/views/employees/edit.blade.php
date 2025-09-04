@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h2 class="text-2xl font-semibold text-800 mb-6">Editar Empleado</h2>

    <form method="POST" action="{{ route('employees.update', ['employee' => $employee->id_employee]) }}">
        @csrf
        @method('PUT')

        <!-- RUT -->
        <div class="mb-4">
            <label for="rut" class="block text-sm font-medium text-700">RUT</label>
            <input type="text" name="rut" id="rut" value="{{ old('rut', $employee->rut) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Nombre -->
        <div class="mb-4">
            <label for="first_name" class="block text-sm font-medium text-700">Nombre</label>
            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $employee->first_name) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Apellido -->
        <div class="mb-4">
            <label for="second_name" class="block text-sm font-medium text-700">Apellido</label>
            <input type="text" name="second_name" id="second_name" value="{{ old('second_name', $employee->second_name) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Fecha de Ingreso -->
        <div class="mb-4">
            <label for="admission_date" class="block text-sm font-medium text-700">Fecha de Ingreso</label>
            <input type="date" name="admission_date" id="admission_date" value="{{ old('admission_date', $employee->admission_date) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Puesto de trabajo -->
        <div class="mb-4">
            <label for="id_position" class="block text-sm font-medium text-700">Puesto de Trabajo</label>
            <select name="id_position" id="id_position"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($positions as $position)
                    <option value="{{ $position->id_position }}" {{ $employee->id_position == $position->id_position ? 'selected' : '' }}>
                        {{ $position->name_position }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('job_positions.edit', $employee->id_position) }}"
               class="text-sm bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 mt-2 inline-block rounded transition">
                Editar Puesto
            </a>
        </div>

        <!-- Contrato -->
        <div class="mb-4">
            <label for="id_contract" class="block text-sm font-medium text-700">Contrato</label>
            <select name="id_contract" id="id_contract"
                    class="mt-1 block w-full border-black-700 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($contracts as $contract)
                    <option value="{{ $contract->id_contract }}" {{ $employee->id_contract == $contract->id_contract ? 'selected' : '' }}>
                        {{ $contract->contract_type }} - ${{ number_format($contract->base_salary, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-2 pt-4"> 
            <a href="{{ route('indexHR') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
