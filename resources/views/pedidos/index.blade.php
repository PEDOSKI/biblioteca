@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2>Listado de Pedidos</h2>

<a href="{{ route('pedidos.create') }}" class="btn btn-primary mb-3">
Nuevo Pedido
</a>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Alumno</th>
<th>Libro ID</th>
<th>Fecha</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

@foreach($pedidos as $pedido)

<tr>

<td>{{ $pedido->id }}</td>

<td>
{{ $pedido->alumno->nombre }}
{{ $pedido->alumno->apellido }}
</td>

<td>{{ $pedido->libro_id }}</td>

<td>{{ $pedido->fecha }}</td>

<td>

<a href="{{ route('pedidos.show',$pedido->id) }}"
class="btn btn-info btn-sm">
Ver
</a>

<a href="{{ route('pedidos.edit',$pedido->id) }}"
class="btn btn-warning btn-sm">
Editar
</a>

<form action="{{ route('pedidos.destroy',$pedido->id) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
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