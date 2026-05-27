<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoría</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4 text-center">Editar Categoría</h2>

            <form action="{{ route('categorias.update', $categoria->id) }}" method="POST" class="card p-4 shadow">
                
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input 
                        type="text" 
                        name="nombre" 
                        class="form-control"
                        value="{{ $categoria->nombre }}" 
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Comentario</label>
                    <textarea 
                        name="comentario" 
                        class="form-control"
                        rows="4">{{ $categoria->comentario }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Actualizar
                    </button>

                    <a href="{{ route('categorias.index') }}" class="btn btn-secondary w-100">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>