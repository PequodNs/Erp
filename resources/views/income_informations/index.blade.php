@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Informes de Ingreso</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('income_informations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            + Nuevo Informe
        </a>
    </div>

    @if($incomeInformations->isEmpty())
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            No hay informes de ingreso registrados.
        </div>
    @else
    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
        <thead class="bg-gray-200 text-left">
            <tr>
                <th class="py-2 px-4 text-gray-600">Empleado</th>
                <th class="py-2 px-4 text-gray-600">Fecha de Entrega</th>
                <th class="py-2 px-4 text-gray-600">Contenido</th>
                <th class="py-2 px-4 text-gray-600 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incomeInformations as $info)
                <tr class="border-b">
                    <td class="py-2 px-4 text-sm text-gray-700">
                        {{ $info->employee->first_name }} {{ $info->employee->second_name }}
                    </td>
                    <td class="py-2 px-4 text-sm text-gray-700">
                        {{ \Carbon\Carbon::parse($info->delivery_date)->format('d/m/Y') }}
                    </td>
                    <td class="py-2 px-4 text-sm text-gray-700">
                        {{ Str::limit($info->content, 50) }}
                    </td>
                    <td class="py-2 px-4 text-sm text-center space-x-2">
                        <a href="{{ route('income_informations.edit', $info->id) }}"
                           class="text-yellow-500 hover:underline">
                            Editar
                        </a>
                        <form action="{{ route('income_informations.destroy', $info->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('¿Estás seguro de eliminar este informe?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
