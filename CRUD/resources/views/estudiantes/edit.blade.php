@extends('layouts.app')

@section('title', 'Editar Estudiante')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Editar Estudiante</h1>
        <a href="{{ route('estudiantes.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('estudiantes.update', $estudiante) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">
                    Nombre completo
                </label>
                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $estudiante->nombre) }}"
                       placeholder="Ej. Juan Pérez García"
                       class="w-full border border-gray-300 rounded px-4 py-2
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Correo --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">
                    Correo electrónico
                </label>
                <input type="email"
                       name="correo"
                       value="{{ old('correo', $estudiante->correo) }}"
                       placeholder="Ej. juan@correo.com"
                       class="w-full border border-gray-300 rounded px-4 py-2
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Carrera --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">
                    Carrera
                </label>
                <select name="carrera_id"
                        class="w-full border border-gray-300 rounded px-4 py-2
                               focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Selecciona una carrera --</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id }}"
                            {{ old('carrera_id', $estudiante->carrera_id) == $carrera->id ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Semestre --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">
                    Semestre
                </label>
                <input type="number"
                       name="semestre"
                       value="{{ old('semestre', $estudiante->semestre) }}"
                       min="1"
                       max="12"
                       placeholder="Ej. 4"
                       class="w-full border border-gray-300 rounded px-4 py-2
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <button type="submit"
                    class="bg-yellow-400 text-white px-6 py-2 rounded hover:bg-yellow-500">
                Actualizar Estudiante
            </button>

        </form>
    </div>

@endsection