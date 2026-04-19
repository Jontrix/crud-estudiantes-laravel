@extends('layouts.app')

@section('title', 'Editar Carrera')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Editar Carrera</h1>
        <a href="{{ route('carreras.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('carreras.update', $carrera) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">
                    Nombre de la Carrera
                </label>
                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $carrera->nombre) }}"
                       placeholder="Ej. Ingeniería en Sistemas"
                       class="w-full border border-gray-300 rounded px-4 py-2
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Código --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">
                    Código
                </label>
                <input type="text"
                       name="codigo"
                       value="{{ old('codigo', $carrera->codigo) }}"
                       placeholder="Ej. ISC"
                       class="w-full border border-gray-300 rounded px-4 py-2
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <button type="submit"
                    class="bg-yellow-400 text-white px-6 py-2 rounded hover:bg-yellow-500">
                Actualizar Carrera
            </button>

        </form>
    </div>

@endsection