@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Materiales de Capacitación</h1>
        <a href="{{ route('training_materials.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">+ Nuevo Material</a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Título</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Contenido</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Fecha Fin</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Capacitación</th>
                    <th class="px-6 py-3 text-center text-sm font-medium text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($materials as $material)
                    <tr>
                        <td class="px-6 py-4">{{ $material->title }}</td>
                        <td class="px-6 py-4">{{ Str::limit($material->content, 50) }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($material->end_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ $material->training->name }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('training_materials.edit', $material->id) }}"
                               class="text-yellow-600 hover:text-yellow-800 px-3">Editar</a>
                            <form action="{{ route('training_materials.destroy', $material->id) }}" method="POST"
                                  onsubmit="return confirm('¿Estás seguro de eliminar este material?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 px-3">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-6">No hay materiales registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
