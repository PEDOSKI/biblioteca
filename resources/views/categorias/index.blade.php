<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Categorías</h2>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            Nueva Categoría
        </a>
    </div>

    <table class="table table-striped table-hover table-bordered shadow">
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Comentario</th>
                <th width="220">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($categorias as $cat)
            <tr>
                <td class="text-center">{{ $cat->id }}</td>
                <td>{{ $cat->nombre }}</td>
                <td>{{ $cat->comentario }}</td>

                <td class="text-center">
                    <a href="{{ route('categorias.edit', $cat->id) }}" class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Seguro que desea borrar esta categoría?')">
                            Borrar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

</body>
</html>