@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Listado de Beneficios</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($benefits->isEmpty())
        <p>No hay beneficios registrados.</p>
    @else
        <table class="table-auto w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-200 text-left text-sm font-medium text-gray-600 uppercase tracking-wider">
                    <th class="py-2 px-4 ">Nombre</th>
                    <th class="py-2 px-4 ">Descripción</th>
                    <th class="py-2 px-4 ">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($benefits as $benefit)
                    <tr class="border-b">
                        <td class="py-2 px-4 text-sm text-gray-600">{{ $benefit->name }}</td>
                        <td class="py-2 px-4 text-sm text-gray-600">{{ $benefit->description }}</td>
                        <td class="py-2 px-4 space-x-2">
                            <a href="{{ route('benefits.edit', $benefit->id) }}" class="text-yellow-500 hover:underline">Editar</a>
                            <form action="{{ route('benefit_destroy', $benefit->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este beneficio?')" class="text-red-500 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-4">
        <a href="{{ route('benefits.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Crear nuevo beneficio
        </a>
    </div>
</div>
@endsection