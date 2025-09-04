@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Editar Contrato</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contracts.update', $contract->id_contract) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Tipo de Contrato -->
        <div>
            <label for="contract_type" class="block text-gray-700 font-semibold mb-2">Tipo de Contrato</label>
            <input type="text" name="contract_type" id="contract_type"
                   value="{{ old('contract_type', $contract->contract_type) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Fecha de Inicio -->
        <div>
            <label for="start_date" class="block text-gray-700 font-semibold mb-2">Fecha de Inicio</label>
            <input type="date" name="start_date" id="start_date"
                   value="{{ old('start_date', $contract->start_date) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Fecha de Término -->
        <div>
            <label for="end_date" class="block text-gray-700 font-semibold mb-2">Fecha de Término</label>
            <input type="date" name="end_date" id="end_date"
                   value="{{ old('end_date', $contract->end_date) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Sueldo Base -->
        <div>
            <label for="base_salary" class="block text-gray-700 font-semibold mb-2">Sueldo Base</label>
            <input type="number" name="base_salary" id="base_salary" step="0.01" min="0"
                   value="{{ old('base_salary', $contract->base_salary) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Estado -->
        <div>
            <label for="state" class="block text-gray-700 font-semibold mb-2">Estado</label>
            <select name="state" id="state" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" disabled>Selecciona un estado</option>
                <option value="activo" {{ old('state', $contract->state) == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ old('state', $contract->state) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('contracts.index') }}" class="mr-4 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">Guardar Cambios</button>
        </div>
    </form>
</div>
@endsection