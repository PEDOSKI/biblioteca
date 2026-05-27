@extends('layouts.app')

@section('content')

<div class="container">

<h2>Detalle Alumno</h2>

<p><b>DNI:</b> {{ $alumno->dni }}</p>
<p><b>Nombre:</b> {{ $alumno->nombre }}</p>
<p><b>Apellido:</b> {{ $alumno->apellido }}</p>
<p><b>Dirección:</b> {{ $alumno->direccion }}</p>
<p><b>Carrera:</b> {{ $alumno->carrera->nombre }}</p>

<a href="{{ route('alumnos.index') }}" class="btn btn-secondary">
Volver
</a>

</div>

@endsection