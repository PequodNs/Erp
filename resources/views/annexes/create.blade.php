@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Crear nuevo anexo</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Se encontraron errores:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('store_annex') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label for="contract_id" class="block text-sm font-medium text-700">Contrato</label>
            <select name="contract_id" id="contract_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccione un contrato</option>
                @foreach ($contracts as $contract)
                    <option value="{{ $contract->id_contract }}" {{ old('contract_id') == $contract->id_contract ? 'selected' : '' }}>
                        Contrato #{{ $contract->id_contract }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-700">Descripción</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="date" class="block text-sm font-medium text-700">Fecha</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="file" class="block text-sm font-medium text-700">Archivo (PDF, imagen, etc.)</label>
            <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="mt-1 block w-full" />
        </div>

        <div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Guardar anexo
            </button>
            <a href="{{ route('annexes.index') }}" class="ml-2 text-600 hover:underline">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection