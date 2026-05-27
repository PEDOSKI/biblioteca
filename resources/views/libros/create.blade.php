@extends('layouts.app')

@section('content')

<div class="container">

<h2>Nuevo Libro</h2>

<form id="formLibro"
action="{{ route('libros.store') }}"
method="POST"
enctype="multipart/form-data">

@csrf

<input type="text"
name="titulo"
placeholder="Título"
class="form-control mb-2">

<input type="text"
name="autor"
placeholder="Autor"
class="form-control mb-2">

<input type="text"
name="editorial"
placeholder="Editorial"
class="form-control mb-2">

<input type="number"
name="anio"
placeholder="Año"
class="form-control mb-2">

<select name="categoria_id"
class="form-control mb-2">

@foreach($categorias as $categoria)

<option value="{{ $categoria->id }}">
{{ $categoria->nombre }}
</option>

@endforeach

</select>

<label>Imagen del Libro</label>

<input type="file"
name="imagen"
id="imagen"
class="form-control mb-3">

<button type="button"
class="btn btn-success"
onclick="confirmarGuardado()">
Guardar
</button>

</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function confirmarGuardado() {

    let input = document.getElementById('imagen');

    if(input.files && input.files[0]) {

        let reader = new FileReader();

        reader.onload = function(e) {

            Swal.fire({

                title: '¿Desea guardar esta imagen?',
                imageUrl: e.target.result,
                imageWidth: 200,
                imageHeight: 200,
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar'

            }).then((result) => {

                if(result.isConfirmed) {

                    document.getElementById('formLibro').submit();

                }

            });

        }

        reader.readAsDataURL(input.files[0]);

    } else {

        Swal.fire({
            icon: 'warning',
            title: 'Seleccione una imagen'
        });

    }
}

</script>

@endsection