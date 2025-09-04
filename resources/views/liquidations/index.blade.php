@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Listado de Liquidaciones</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="table-auto w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">
                <th class="py-2 px-4">Empleado</th>
                <th class="py-2 px-4">Mes</th>
                <th class="py-2 px-4">Año</th>
                <th class="py-2 px-4">Sueldo Bruto</th>
                <th class="py-2 px-4">Descuentos</th>
                <th class="py-2 px-4">Sueldo Líquido</th>
                <th class="py-2 px-4">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($liquidations as $liquidation)
                <tr class="border-b">
                    <td class="py-2 px-4 text-gray-600">{{ $liquidation->employee->first_name }} {{ $liquidation->employee->second_name }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ $liquidation->month }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ $liquidation->year }}</td>
                    <td class="py-2 px-4 text-gray-600">${{ number_format($liquidation->gross_salary, 0, ',', '.') }}</td>
                    <td class="py-2 px-4 text-gray-600">${{ number_format($liquidation->deductions, 0, ',', '.') }}</td>
                    <td class="py-2 px-4 font-semibold text-green-700">${{ number_format($liquidation->net_salary, 0, ',', '.') }}</td>
                    <td class="py-2 px-4 space-x-2">
                        <a href="{{ route('edit_liquidation', $liquidation->id_settlement) }}" class="text-yellow-500 hover:underline">Editar</a>
                        <form action="{{ route('liquidations.destroy', $liquidation->id_settlement) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar esta liquidación?')" class="text-red-500 hover:underline">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('create_liquidation') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Crear nueva liquidación
        </a>
    </div>
</div>
@endsection