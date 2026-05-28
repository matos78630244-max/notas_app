<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Notas App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow mb-8">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('notas.index') }}"
               class="text-xl font-bold text-green-600">
                📒 Notas App
            </a>
            <a href="{{ route('notas.create') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg
                      hover:bg-green-700 text-sm font-medium">
                + Nueva nota
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 pb-12">

        @if(session('exito'))
            <div class="bg-green-100 border border-green-400 text-green-800
                        rounded-lg px-4 py-3 mb-6">
                {{ session('exito') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>