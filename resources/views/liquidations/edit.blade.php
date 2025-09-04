@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Editar liquidación</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Se encontraron errores:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('liquidations.update', $liquidation->id_settlement) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="id_employee" class="block text-sm font-medium text-700">Empleado</label>
            <select name="id_employee" id="id_employee" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccione un empleado</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id_employee }}" {{ old('id_employee', $liquidation->id_employee) == $employee->id_employee ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->second_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="month" class="block text-sm font-medium text-700">Mes</label>
            <input type="number" name="month" id="month" min="1" max="12" value="{{ old('month', $liquidation->month) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="year" class="block text-sm font-medium text-700">Año</label>
            <input type="number" name="year" id="year" min="2000" value="{{ old('year', $liquidation->year) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="gross_salary" class="block text-sm font-medium text-700">Sueldo Bruto</label>
            <input type="number" step="0.01" name="gross_salary" id="gross_salary" value="{{ old('gross_salary', $liquidation->gross_salary) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="discounts" class="block text-sm font-medium text-700">Descuentos</label>
            <input type="number" step="0.01" name="discounts" id="discounts" value="{{ old('discounts', $liquidation->discounts) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="net_salary" class="block text-sm font-medium text-700">Sueldo Neto</label>
            <input type="number" step="0.01" name="net_salary" id="net_salary" value="{{ old('net_salary', $liquidation->net_salary) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                Actualizar liquidación
            </button>
            <a href="{{ route('liquidations.index') }}" class="ml-2 text-600 hover:underline">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection