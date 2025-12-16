<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Final</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white h-screen flex flex-col justify-center items-center">
    <div class="text-center">
        <h1 class="text-5xl font-bold mb-4 text-blue-500">Proyecto Final</h1>
        <h2 class="text-2xl mb-8">Isaac Baltazar</h2>
        
        <div class="space-x-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-blue-600 px-6 py-2 rounded font-bold hover:bg-blue-500 transition">Ir al Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-green-600 px-6 py-2 rounded font-bold hover:bg-green-500 transition">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="bg-gray-600 px-6 py-2 rounded font-bold hover:bg-gray-500 transition">Registrarse</a>
                @endauth
            @endif
        </div>
    </div>
</body>
</html>