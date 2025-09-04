@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Listado de Comunicaciones</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('communications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Nueva Comunicación
        </a>
    </div>

    @if($communications->isEmpty())
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            No hay comunicaciones registradas.
        </div>
    @else
    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
        <thead class="bg-gray-200 text-left">
            <tr>
                <th class="py-2 px-4 text-gray-600">Tipo</th>
                <th class="py-2 px-4 text-gray-600">Mensaje</th>
                <th class="py-2 px-4 text-gray-600">Fecha</th>
                <th class="py-2 px-4 text-gray-600">Empleado</th>
                <th class="py-2 px-4 text-gray-600 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($communications as $communication)
                <tr class="border-b">
                    <td class="py-2 px-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if($communication->type == 'Urgente') bg-red-100 text-red-800
                            @elseif($communication->type == 'General') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $communication->type }}
                        </span>
                    </td>
                    <td class="py-2 px-4 text-sm text-gray-600">
                        {{ Str::limit($communication->message, 50) }}
                    </td>
                    <td class="py-2 px-4 text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($communication->date)->format('d/m/Y') }}
                    </td>
                    <td class="py-2 px-4 text-sm text-gray-600">
                        {{ $communication->employee->first_name }} {{ $communication->employee->second_name }}
                    </td>
                    <td class="py-2 px-4 text-sm text-center space-x-2">
                        <a href="{{ route('communications.edit', $communication->id) }}"
                           class="text-yellow-500 hover:underline">
                            Editar
                        </a>
                        <form action="{{ route('communications.destroy', $communication->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('¿Estás seguro de eliminar esta comunicación?');">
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