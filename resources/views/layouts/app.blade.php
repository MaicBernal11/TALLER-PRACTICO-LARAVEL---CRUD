<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion De Vehiculos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <header class="bg-dark  text-white py-3 text-center">
        <nav style="text-align: right; text-decoration: none;">
            <a href="/" class="text-white mx-3">Inicio</a>
            <a href="/marcas" class="text-white mx-3">Marcas</a>
            <a href="/modelos" class="text-white mx-3">Modelos</a>
            <a href="/vehiculos" class="text-white mx-3">Vehículos</a>
        </nav>

        <h1>CRUD de Vehiculos con Laravel</h1>


    </header>

    <div class="container py-4" style="min-height: 75vh;">
        @yield('content')
    </div>

    <footer class="bg-dark text-white py-3 text-center">
        <div class="container">
            <p class="text-center mt-4">© 2026 Gestion De Vehiculos. All rights reserved.</p>
    </footer>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>