<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartHealth Watch - Bienvenido</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-teal-50 to-green-100 min-h-screen flex flex-col">

    <!-- Barra superior -->
    <header class="flex justify-between items-center p-4 bg-white shadow-md">
        <h1 class="text-2xl font-bold text-teal-700">SmartHealth Watch</h1>
        <nav>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition">Inicio</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-2 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">Registrarse</a>
                    @endif
                @endauth
            @endif
        </nav>
    </header>

    <!-- Contenido principal -->
    <main class="flex-1 flex flex-col items-center justify-center text-center px-4">
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966489.png" alt="SmartHealth Logo" class="w-28 h-28 mb-6 animate-bounce">
        <h2 class="text-4xl font-bold text-teal-700 mb-4">Bienvenido a SmartHealth Watch</h2>
        <p class="text-lg text-gray-700 max-w-2xl mb-6">
            Tu aliado para el cuidado de tu salud. Con SmartHealth Watch podrás registrar tu presión arterial, consultar tus promedios diarios, semanales y mensuales, y mantener a tus contactos de emergencia siempre a la mano.
        </p>
        <div>
            <a href="{{ route('login') }}" class="px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition shadow-lg">Comenzar</a>
        </div>
    </main>

    <!-- Pie de página -->
    <footer class="bg-white text-center py-4 text-gray-600 shadow-inner">
        &copy; {{ date('Y') }} SmartHealth Watch. Todos los derechos reservados.
    </footer>
</body>
</html>
