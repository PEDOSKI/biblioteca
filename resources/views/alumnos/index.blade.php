@extends('layouts.app')

@section('content')

<div class="container mt-5">

<h2>Listado de Alumnos</h2>

<a href="{{ route('alumnos.create') }}" class="btn btn-primary mb-3">
Nuevo Alumno
</a>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>DNI</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Carrera</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

@foreach($alumnos as $alumno)

<tr>
<td>{{ $alumno->id }}</td>
<td>{{ $alumno->dni }}</td>
<td>{{ $alumno->nombre }}</td>
<td>{{ $alumno->apellido }}</td>
<td>{{ $alumno->carrera->nombre }}</td>

<td>
<a href="{{ route('alumnos.show',$alumno->id) }}" class="btn btn-info btn-sm">Ver</a>

<a href="{{ route('alumnos.edit',$alumno->id) }}" class="btn btn-warning btn-sm">Editar</a>
</td>

</tr>

@endforeach

</tbody>
</table>

</div>

@endsection