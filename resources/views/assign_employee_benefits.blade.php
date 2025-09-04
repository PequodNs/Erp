@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-3xl">
    <h1 class="text-2xl font-bold mb-6">Asignar Beneficios a Empleados</h1>

    {{-- Selección de empleado --}}
    <form method="GET" action="{{ route('employee_benefits.index') }}" class="mb-6">
        <label for="employee_id" class="block mb-2 font-medium">Seleccione un empleado</label>
        <select name="employee_id" id="employee_id" required class="w-full border p-2 rounded mb-4">
            <option value="">-- Seleccione --</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id_employee }}" {{ request('employee_id') == $employee->id_employee ? 'selected' : '' }}>
                    {{ $employee->first_name }} {{ $employee->second_name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Ver beneficios</button>
    </form>

    @if(isset($selectedEmployee))
        <h2 class="text-xl font-semibold mb-4">Beneficios para {{ $selectedEmployee->first_name }} {{ $selectedEmployee->second_name }}</h2>

        {{-- Formulario para asignar beneficios --}}
        <form method="POST" action="{{ route('employee_benefits.store') }}" class="mb-6">
            @csrf
            <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id_employee }}">

            <label for="benefit_id" class="block mb-2 font-medium">Seleccionar beneficio para asignar</label>
            <select name="benefit_id" id="benefit_id" required class="w-full border p-2 rounded mb-4">
                <option value="">-- Seleccione beneficio --</option>
                @foreach ($benefits as $benefit)
                    @if (!$employeeBenefits->contains('id', $benefit->id))
                        <option value="{{ $benefit->id }}">{{ $benefit->name }}</option>
                    @endif
                @endforeach
            </select>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Asignar beneficio</button>
        </form>

        {{-- Lista de beneficios asignados --}}
        @if($employeeBenefits->isEmpty())
            <p>Este empleado no tiene beneficios asignados.</p>
        @else
            <table class="w-full bg-white rounded shadow">
                <thead class="bg-gray-200 text-gray-700 uppercase text-sm">
                    <tr>
                        <th class="py-2 px-4 text-left">Beneficio</th>
                        <th class="py-2 px-4">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeeBenefits as $benefit)
                        <tr class="border-t">
                            <td class="py-2 px-4 text-gray-700">{{ $benefit->name }}</td>
                            <td class="py-2 px-4 text-center">
                                <form method="POST" action="{{ route('employee_benefits.destroy') }}" onsubmit="return confirm('¿Eliminar este beneficio asignado?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id_employee }}">
                                    <input type="hidden" name="benefit_id" value="{{ $benefit->id }}">
                                    <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif
</div>
@endsection