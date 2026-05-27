@extends('layouts.app')

@section('content')

<div class="container">

<h2>Editar Pedido</h2>

<form action="{{ route('pedidos.update',$pedido->id) }}" method="POST">
@csrf
@method('PUT')

<select name="alumno_id" class="form-control mb-2">
@foreach($alumnos as $alumno)
<option value="{{ $alumno->id }}"
{{ $pedido->alumno_id == $alumno->id ? 'selected' : '' }}>
{{ $alumno->nombre }}
</option>
@endforeach
</select>

<input type="number" name="libro_id" value="{{ $pedido->libro_id }}" class="form-control mb-2">

<input type="date" name="fecha" value="{{ $pedido->fecha }}" class="form-control mb-2">

<button class="btn btn-warning">Actualizar</button>

</form>

</div>

@endsection