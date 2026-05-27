@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2>Listado de Libros</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<a href="{{ route('libros.create') }}"
class="btn btn-primary mb-3">

Nuevo Libro

</a>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Título</th>
<th>Autor</th>
<th>Categoría</th>
<th>Imagen</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

@foreach($libros as $libro)

<tr>

<td>{{ $libro->id }}</td>

<td>{{ $libro->titulo }}</td>

<td>{{ $libro->autor }}</td>

<td>{{ $libro->categoria->nombre }}</td>

<td>

@if($libro->imagen)

<img src="{{ asset('storage/'.$libro->imagen) }}"
width="80">

@else

Sin imagen

@endif

</td>

<td>

<a href="{{ route('libros.show',$libro->id) }}"
class="btn btn-info btn-sm">

Ver

</a>

<a href="{{ route('libros.edit',$libro->id) }}"
class="btn btn-warning btn-sm">

Editar

</a>

<form action="{{ route('libros.destroy',$libro->id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Desea eliminar este libro?')">

Eliminar

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection