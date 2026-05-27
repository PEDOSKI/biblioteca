@extends('layouts.app')

@section('content')

<div class="container">

<h2>Editar Alumno</h2>

<form action="{{ route('alumnos.update',$alumno->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="dni" value="{{ $alumno->dni }}" class="form-control mb-2">
<input type="text" name="nombre" value="{{ $alumno->nombre }}" class="form-control mb-2">
<input type="text" name="apellido" value="{{ $alumno->apellido }}" class="form-control mb-2">
<input type="text" name="direccion" value="{{ $alumno->direccion }}" class="form-control mb-2">

<select name="carrera_id" class="form-control mb-2">
@foreach($carreras as $carrera)
<option value="{{ $carrera->id }}" 
{{ $alumno->carrera_id == $carrera->id ? 'selected' : '' }}>
{{ $carrera->nombre }}
</option>
@endforeach
</select>

<button class="btn btn-warning">Actualizar</button>

</form>

</div>

@endsection