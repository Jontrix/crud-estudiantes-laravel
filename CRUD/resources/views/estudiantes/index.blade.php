@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Listado de Estudiantes</h1>
        <a href="{{ route('estudiantes.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nuevo Estudiante
        </a>
    </div>

    {{-- Tabla de estudiantes --}}
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Nombre</th>
                    <th class="px-6 py-3">Correo</th>
                    <th class="px-6 py-3">Carrera</th>
                    <th class="px-6 py-3">Semestre</th>
                    <th class="px-6 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($estudiantes as $estudiante)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-6 py-3">{{ $estudiante->id }}</td>
                        <td class="px-6 py-3">{{ $estudiante->nombre }}</td>
                        <td class="px-6 py-3">{{ $estudiante->correo }}</td>
                        <td class="px-6 py-3">
                            {{ $estudiante->carrera->nombre ?? 'Sin carrera' }}
                        </td>
                        <td class="px-6 py-3">{{ $estudiante->semestre }}</td>
                        <td class="px-6 py-3 flex gap-3">

                            {{-- Botón editar --}}
                            <a href="{{ route('estudiantes.edit', $estudiante) }}"
                               class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                                Editar
                            </a>

                            {{-- Botón eliminar --}}
                            <form action="{{ route('estudiantes.destroy', $estudiante) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este estudiante?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                    Eliminar
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No hay estudiantes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection