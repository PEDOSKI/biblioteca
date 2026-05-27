@extends('layouts.app')

@section('content')

<div class="container">

<h2>Detalle Carrera</h2>

<p><b>ID:</b> {{ $carrera->id }}</p>
<p><b>Nombre:</b> {{ $carrera->nombre }}</p>
<p><b>Descripción:</b> {{ $carrera->descripcion }}</p>

<a href="{{ route('carreras.index') }}" class="btn btn-secondary">
Volver
</a>

</div>

@endsection