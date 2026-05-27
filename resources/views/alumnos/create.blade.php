@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2>Nuevo Alumno</h2>

<form action="{{ route('alumnos.store') }}" method="POST">
@csrf

<input type="text" name="dni" placeholder="DNI" class="form-control mb-2">
<input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">
<input type="text" name="apellido" placeholder="Apellido" class="form-control mb-2">
<input type="text" name="direccion" placeholder="Dirección" class="form-control mb-2">

<select name="carrera_id" class="form-control mb-2">
@foreach($carreras as $carrera)
<option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
@endforeach
</select>

<button class="btn btn-success">Guardar</button>

</form>

</div>

@endsection