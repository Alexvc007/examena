@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Módulo de Vehiculos</h1>
            <a href="{{ route('vehiculos.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                + Registrar Vehiculo
            </a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-md mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">Auto</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">Placa</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">Color</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">Año</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-slate-900 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($vehiculos as $vehiculo)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $vehiculo->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $vehiculo->auto }} </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $vehiculo->placa }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $vehiculo->color }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                {{ ($vehiculo->anno) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('vehiculos.show', $vehiculo->id) }}" class="text-black">Ver</a>
                                <a href="{{ route('vehiculos.edit', $vehiculo->id) }}" class="text-black">Editar</a>

                                <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-black border-none p-0 cursor-pointer">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay Vehiculos registrados
                                aún.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
