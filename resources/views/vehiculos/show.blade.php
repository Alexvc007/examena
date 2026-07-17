@extends('layouts.app')


@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg p-6">
    <h2 class="text-xl font-bold text-slate-800 mb-4 pb-2">Ficha del Vehiculo</h2>
    
    <div class="space-y-3">
        <div><span class="text-sm font-medium text-slate-900 block">ID</span> <span class="text-sm">{{ $vehiculo->id }}</span></div>
        <div><span class="text-sm font-medium text-slate-900 block">Vehiculo</span> <span class="text-sm">{{ $vehiculo->auto }} </span></div>
        <div><span class="text-sm font-medium text-slate-900 block">Placa (CI)</span> <span class="text-sm">{{ $vehiculo->placa }}</span></div>
        <div><span class="text-sm font-medium text-slate-900 block">Color</span> <span class="text-sm">{{ $vehiculo->color ?? 'No registrada' }}</span></div>
        <div><span class="text-sm font-medium text-slate-900 block">Año</span> <span class="text-sm">${{ ($vehiculo->anno) }}</span></div>
        <div><span class="text-sm font-medium text-slate-900 block">Creado el</span> <span class="text-sm">{{ $vehiculo->created_at->format('d/m/Y H:i') }}</span></div>
    </div>

    <div class="pt-6">
        <a href="{{ route('vehiculos.index') }}" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded">
            Volver
        </a>
    </div>
</div>
@endsection