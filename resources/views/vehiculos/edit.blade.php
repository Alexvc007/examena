@extends('layouts.app')


@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-sm font-medium text-slate-900 mb-6">Editar Vehiculo #{{ $vehiculo->id }}</h2>

    <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-900 mb-1">Auto:</label>
            <input type="text" name="auto" value="{{ old('auto', $vehiculo->auto) }}" class="w-full rounded-md p-2 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900 mb-1">Placa:</label>
            <input type="text" name="placa" value="{{ old('placa', $vehiculo->placa) }}" class="w-full rounded-md p-2 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900 mb-1">Color:</label>
            <input type="text" name="color" value="{{ old('color', $vehiculo->color) }}" class="w-full rounded-md p-2 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900 mb-1">Año:</label>
            <input type="number" name="anno" value="{{ old('anno', $vehiculo->anno) }}" class="w-full rounded-md p-2 border">
        </div>

        <div class="flex items-center space-x-3 pt-4">
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 px-4 rounded transition">
                Actualizar vehiculo
            </button>
            <a href="{{ route('vehiculos.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white font-semibold py-2 px-4 rounded transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection