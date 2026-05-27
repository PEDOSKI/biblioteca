@extends('layouts.app')

@section('content')

<div class="container">

<h2>Editar Categoría</h2>

<form action="{{ route('categoria2.update',$categoria2->id) }}"
method="POST">

@csrf
@method('PUT')

<input type="text"
name="nombre"
value="{{ $categoria2->nombre }}"
class="form-control mb-2">

<input type="text"
name="descripcion"
value="{{ $categoria2->descripcion }}"
class="form-control mb-2">

<button class="btn btn-warning">
Actualizar
</button>

</form>

</div>

@endsection