@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Listado de Finiquitos</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('settlements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Crear nuevo finiquito
        </a>
    </div>

    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="py-2 px-4 text-gray-600">Id</th>
                <th class="py-2 px-4 text-gray-600">Empleado</th>
                <th class="py-2 px-4 text-gray-600">Fecha</th>
                <th class="py-2 px-4 text-gray-600">Monto</th>
                <th class="py-2 px-4 text-gray-600">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($settlements as $settlement)
                <tr class="border-b">
                    <td class="py-2 px-4 text-gray-600">{{ $loop->iteration }}</td>
                    <td class="py-2 px-4 text-gray-600">
                        {{ optional($settlement->employee)->first_name }} {{ optional($settlement->employee)->second_name }}
                    </td>
                    <td class="py-2 px-4 text-gray-600">{{ \Carbon\Carbon::parse($settlement->date)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4 text-gray-600">
                        ${{ number_format($settlement->amount, 0, ',', '.') }}
                    </td>
                    <td class="py-2 px-4 space-x-2">
                        <a href="{{ route('settlements.edit', $settlement->id) }}" class="text-yellow-500 hover:underline">Editar</a>
                        <form action="{{ route('settlements.destroy', $settlement->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este finiquito?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">No hay finiquitos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection