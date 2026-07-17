@extends('layouts.app')


@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-slate-800 mb-6">Registrar Nuevo Vehiculo</h2>

    <form action="{{ route('vehiculos.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Auto:</label>
            <input type="text" name="auto" value="{{ old('auto') }}" class="w-full rounded-md p-2 border">
            @error('auto') <div class="text-rose-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Placa:</label>
            <input type="text" name="placa" value="{{ old('placa') }}" class="w-full rounded-md p-2 border">
            @error('placa') <div class="text-rose-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Color:</label>
            <input type="text" name="color" value="{{ old('color') }}" class="w-full rounded-md p-2 border">
            @error('color') <div class="text-rose-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Año:</label>
            <input type="number" name="anno" value="{{ old('anno') }}" class="w-full rounded-md p-2 border">
            @error('anno') <div class="text-rose-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="flex items-center space-x-3 pt-4">
            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded">
                Guardar Vehiculos
            </button>
            <a href="{{ route('vehiculos.index') }}" class="bg-slate-500 text-white font-semibold py-2 px-4 rounded">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection