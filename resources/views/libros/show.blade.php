@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2>Detalle Libro</h2>

<div class="card p-4">

<p>
<b>ID:</b>
{{ $libro->id }}
</p>

<p>
<b>Título:</b>
{{ $libro->titulo }}
</p>

<p>
<b>Autor:</b>
{{ $libro->autor }}
</p>

<p>
<b>Editorial:</b>
{{ $libro->editorial }}
</p>

<p>
<b>Año:</b>
{{ $libro->anio }}
</p>

<p>
<b>Categoría:</b>
{{ $libro->categoria->nombre }}
</p>

@if($libro->imagen)

<p>
<b>Imagen:</b>
</p>

<img src="{{ asset('storage/'.$libro->imagen) }}"
width="200">

@endif

<br><br>

<a href="{{ route('libros.index') }}"
class="btn btn-secondary">

Volver

</a>

</div>

</div>

@endsection