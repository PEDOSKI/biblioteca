@extends('layouts.app')

@section('content')

<div class="container">

<h2>Editar Carrera</h2>

<form action="{{ route('carreras.update',$carrera->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $carrera->nombre }}" class="form-control mb-2">

<input type="text" name="descripcion" value="{{ $carrera->descripcion }}" class="form-control mb-2">

<button class="btn btn-warning">Actualizar</button>

</form>

</div>

@endsection