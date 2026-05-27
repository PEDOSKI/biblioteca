@extends('layouts.app')

@section('content')

<div class="container">

<h2>Nueva Categoría</h2>

<form action="{{ route('categoria2.store') }}"
method="POST">

@csrf

<input type="text"
name="nombre"
placeholder="Nombre"
class="form-control mb-2">

<input type="text"
name="descripcion"
placeholder="Descripción"
class="form-control mb-2">

<button class="btn btn-success">
Guardar
</button>

</form>

</div>

@endsection