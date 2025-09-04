@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Listado de Contratos</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('contracts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Crear Nuevo Contrato
        </a>
    </div>

    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="py-2 px-4 text-gray-600">ID</th>
                <th class="py-2 px-4 text-gray-600">Tipo de Contrato</th>
                <th class="py-2 px-4 text-gray-600">Estado</th>
                <th class="py-2 px-4 text-gray-600">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contracts as $contract)
                <tr class="border-b">
                    <td class="py-2 px-4 text-gray-600">{{ $contract->id_contract }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ $contract->contract_type }}</td>
                    <td class="py-2 px-4 text-gray-600">{{ $contract->state }}</td>
                    <td class="py-2 px-4 space-x-2">
                        <a href="{{ route('contracts.create', $contract->id_contract) }}" class="text-yellow-500 hover:underline">Editar</a>
                        <form action="{{ route('delete_contract', $contract->id_contract) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este contrato?')" class="text-red-500 hover:underline">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if($contracts->isEmpty())
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">No hay contratos registrados.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection