@extends('layouts.app')

@section('content')

<div class="container">

<h2>Nuevo Pedido</h2>

<form action="{{ route('pedidos.store') }}" method="POST">
@csrf

<label>Alumno</label>
<select name="alumno_id" class="form-control mb-2">
@foreach($alumnos as $alumno)
<option value="{{ $alumno->id }}">
{{ $alumno->nombre }} {{ $alumno->apellido }}
</option>
@endforeach
</select>

<label>Libro ID</label>
<input type="number" name="libro_id" class="form-control mb-2">

<label>Fecha</label>
<input type="date" name="fecha" class="form-control mb-2">

<button class="btn btn-success">Guardar</button>

</form>

</div>

@endsection

