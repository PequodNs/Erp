@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-bold text-800 mb-6">Editar Comunicación</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('communications.update', $communication->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Tipo de comunicado -->
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">Tipo</label>
            <select name="type" id="type" required
                    class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ $communication->type == $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Fecha del comunicado -->
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700">Fecha</label>
            <input type="date" name="date" id="date" required
                   value="{{ old('date', \Carbon\Carbon::parse($communication->date)->format('Y-m-d')) }}"
                   class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Mensaje -->
        <div>
            <label for="message" class="block text-sm font-medium text-gray-700">Mensaje</label>
            <textarea name="message" id="message" rows="5" required
                      class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Escribe el contenido del comunicado aquí...">{{ old('message', $communication->message) }}</textarea>
        </div>

        <!-- Empleado Responsable -->
        <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700">Empleado Responsable</label>
            <select name="employee_id" id="employee_id" required
                    class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Seleccione un empleado</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id_employee }}" 
                        {{ $communication->employee_id == $employee->id_employee ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->second_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('communications.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Cancelar</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Actualizar Comunicado</button>
        </div>
    </form>
</div>
@endsection
