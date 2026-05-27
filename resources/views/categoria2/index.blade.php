@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2>Listado Categorías</h2>

<a href="{{ route('categoria2.create') }}"
class="btn btn-primary mb-3">

Nueva Categoría

</a>

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Descripción</th>
</tr>

</thead>

<tbody>

@foreach($categorias as $categoria)

<tr>

<td>{{ $categoria->id }}</td>

<td>{{ $categoria->nombre }}</td>

<td>{{ $categoria->descripcion }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection