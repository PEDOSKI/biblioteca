@extends('layouts.app')

@section('content')

<div class="container">

<h2>Editar Libro</h2>

<form action="{{ route('libros.update',$libro->id) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<input type="text"
name="titulo"
value="{{ $libro->titulo }}"
class="form-control mb-2">

<input type="text"
name="autor"
value="{{ $libro->autor }}"
class="form-control mb-2">

<input type="text"
name="editorial"
value="{{ $libro->editorial }}"
class="form-control mb-2">

<input type="number"
name="anio"
value="{{ $libro->anio }}"
class="form-control mb-2">

<select name="categoria_id"
class="form-control mb-2">

@foreach($categorias as $categoria)

<option value="{{ $categoria->id }}"

@if($categoria->id == $libro->categoria_id)
selected
@endif

>

{{ $categoria->nombre }}

</option>

@endforeach

</select>

@if($libro->imagen)

<p>Imagen actual:</p>

<img src="{{ asset('storage/'.$libro->imagen) }}"
width="120"
class="mb-3">

@endif

<label>Nueva Imagen</label>

<input type="file"
name="imagen"
class="form-control mb-3">

<button class="btn btn-warning">
Actualizar
</button>

</form>

</div>

@endsection