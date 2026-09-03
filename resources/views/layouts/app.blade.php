<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Taller Laravel - EvalTech')</title>
    <!-- Importando Bootstrap 5 desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1">🚀 Taller Laravel - EvalTech</span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container my-5">
        <div class="card shadow-sm border-0 p-4 bg-white rounded-4">
            @yield('contenido')
        </div>
    </main>

    <!-- Footer opcional -->
    <footer class="text-center text-muted py-3">
        <small>Desarrollado con Laravel & Blade</small>
    </footer>

</body>
</html>