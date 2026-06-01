<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Biblioteca Digital')</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @yield('contenido')
    
    <script>
        // Confirmación para eliminar
        function confirmarEliminar(mensaje) {
            return confirm(mensaje || '¿Estás seguro de que deseas eliminar este registro?');
        }
    </script>
</body>
</html>