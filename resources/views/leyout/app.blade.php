<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <title>@yield('title')</title>
</head>
<body>
    <h1>Listado de materias</h1>
    <ul>
        @foreach($materias as $materia)
        <li>{{ $materia }}</li>
    @endforeach
</ul>
</body>
</html>