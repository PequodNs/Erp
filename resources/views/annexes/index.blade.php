@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Listado de Anexos</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="table-auto w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">
                <th class="py-2 px-4">Id Contrato</th>
                <th class="py-2 px-4">Descripción</th>
                <th class="py-2 px-4">Fecha</th>
                <th class="py-2 px-4">Archivo</th>
                <th class="py-2 px-4">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($annexes as $annex)
                <tr class="border-b">
                    <td class="py-2 px-4 text-gray-600">{{ $annex->contract->id_contract ?? 'Sin contrato' }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ $annex->description }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ \Carbon\Carbon::parse($annex->date)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4 text-gray-600">
                        @if($annex->file_path)
                            <a href="{{ asset('storage/' . $annex->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Ver archivo</a>
                        @else
                            Sin archivo
                        @endif
                    </td>
                    <td class="py-2 px-4 space-x-2">
                        <a href="{{ route('annexes.edit', $annex->id) }}" class="text-yellow-500 hover:underline">Editar</a>
                        <form action="{{ route('delete_annex', $annex->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este anexo?')" class="text-red-500 hover:underline">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('annexes.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Crear nuevo anexo
        </a>
    </div>
</div>
@endsection