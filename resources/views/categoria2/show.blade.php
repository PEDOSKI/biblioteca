@extends('layouts.app')

@section('content')

<div class="container">

<h2>Detalle Categoría</h2>

<p>
<b>ID:</b>
{{ $categoria2->id }}
</p>

<p>
<b>Nombre:</b>
{{ $categoria2->nombre }}
</p>

<p>
<b>Descripción:</b>
{{ $categoria2->descripcion }}
</p>

<a href="{{ route('categoria2.index') }}"
class="btn btn-secondary">

Volver

</a>

</div>

@endsection