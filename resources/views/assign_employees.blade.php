@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">
        Asignar Empleados a la Capacitación: <span class="text-blue-600">{{ $training->name }}</span>
    </h2>

    <form method="POST" action="{{ route('trainings.assign_employees.store', $training->id) }}">
        @csrf

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Selecciona empleados:</label>
            <div class="grid grid-cols-2 gap-4">
                @foreach($employees as $employee)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="employees[]" value="{{ $employee->id_employee }}" class="form-checkbox">
                        <span>{{ $employee->first_name }} {{ $employee->second_name }} - {{ $employee->rut }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('trainings.index') }}"
               class="mr-4 px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancelar</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Guardar Asignación</button>
        </div>
    </form>
</div>
@endsection