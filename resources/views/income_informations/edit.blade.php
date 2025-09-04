@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-bold text-800 mb-6">Editar Información de Ingreso</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('income_informations.update', $incomeInformation->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Empleado -->
        <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700">Empleado</label>
            <select name="employee_id" id="employee_id" required
                    class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Seleccione un empleado</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id_employee }}"
                        {{ $incomeInformation->employee_id == $employee->id_employee ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->second_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Fecha -->
        <div>
            <label for="delivery_date" class="block text-sm font-medium text-gray-700">Fecha de Entrega</label>
            <input type="date" name="delivery_date" id="delivery_date" required
                   value="{{ old('delivery_date', \Carbon\Carbon::parse($incomeInformation->delivery_date)->format('Y-m-d')) }}"
                   class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Contenido -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700">Contenido</label>
            <textarea name="content" id="content" rows="5" required
                      class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Describe la información...">{{ old('content', $incomeInformation->content) }}</textarea>
        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('income_informations.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Cancelar</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Actualizar</button>
        </div>
    </form>
</div>
@endsection
