<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRUD Estudiantes')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-blue-700 text-white px-6 py-4 shadow">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <span class="font-bold text-lg">CRUD Estudiantes</span>
            <div class="flex gap-6">
                <a href="{{ route('estudiantes.index') }}"
                   class="hover:underline">
                    Estudiantes
                </a>
                <a href="{{ route('carreras.index') }}"
                   class="hover:underline">
                    Carreras
                </a>
            </div>
        </div>
    </nav>

    {{-- Contenido principal --}}
    <main class="max-w-5xl mx-auto px-6 py-8">

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800
                        px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Mensaje de error general --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800
                        px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{-- Errores de validación --}}
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800
                        px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Aquí se inyecta el contenido de cada vista --}}
        @yield('content')

    </main>

</body>
</html>