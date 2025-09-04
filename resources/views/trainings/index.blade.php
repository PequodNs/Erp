@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-800">Capacitaciones Disponibles</h1>
        <a href="{{ route('trainings.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
            + Nueva Capacitación
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-4 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($trainings->isEmpty())
        <div class="bg-white p-6 rounded shadow text-center text-gray-600">
            No hay capacitaciones registradas.
        </div>
    @else
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <table class="min-w-full table-auto divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Link del Curso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Inicio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Término</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($trainings as $training)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $training->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ Str::limit($training->description, 50) ?? 'Sin descripción' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($training->start_date)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($training->end_date)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            <div class="flex flex-wrap justify-center gap-2">
                                <!-- Editar -->
                                <a href="{{ route('trainings.edit', $training->id) }}"
                                   class="text-yellow-600 hover:text-yellow-800 font-medium px-3 py-1 rounded hover:bg-yellow-100 transition">
                                    Editar
                                </a>

                                <!-- Eliminar -->
                                <form action="{{ route('trainings.destroy', $training->id) }}" method="POST"
                                      onsubmit="return confirm('¿Estás seguro de eliminar esta capacitación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium px-3 py-1 rounded hover:bg-red-100 transition">
                                        Eliminar
                                    </button>
                                </form>

                                <!-- Asignar empleados AUN NO FUNCIONA -->
                                <a href="{{ route('trainings.assign_employees', $training->id) }}"
                                   class="bg-indigo-600 text-white font-medium px-3 py-1 rounded hover:bg-indigo-700 transition">
                                    Asignar Empleados
                                </a>

                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
