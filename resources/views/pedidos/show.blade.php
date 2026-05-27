@extends('layouts.app')

@section('content')

<div class="container">

<h2>Detalle Pedido</h2>

<p><b>Alumno:</b> {{ $pedido->alumno->nombre }}</p>
<p><b>Libro ID:</b> {{ $pedido->libro_id }}</p>
<p><b>Fecha:</b> {{ $pedido->fecha }}</p>

<a href="{{ route('pedidos.index') }}" class="btn btn-secondary">
Volver
</a>

</div>

@endsection