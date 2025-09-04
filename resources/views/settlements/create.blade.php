@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Crear nuevo finiquito</h1>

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

    <form action="{{ route('settlements.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="employee_id" class="block text-sm font-medium text-700">Empleado</label>
            <select name="employee_id" id="employee_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccione un empleado</option>
                @foreach ($employees as $employee)
                   <option value="{{ $employee->id_employee }}" @selected(old('employee_id')== $employee->id_employee)>
                        {{ $employee->first_name }} {{ $employee->second_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date" class="block text-sm font-medium text-700">Fecha de finiquito</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="amount" class="block text-sm font-medium text-700">Monto</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="0" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Guardar finiquito
            </button>
            <a href="{{ route('settlements.index') }}" class="ml-2 text-600 hover:underline">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection