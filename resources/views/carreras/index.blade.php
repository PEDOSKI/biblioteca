@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">Listado de Carreras</h2>

    <a href="{{ route('carreras.create') }}" class="btn btn-primary mb-3">
        Nueva Carrera
    </a>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th width="220">Acciones</th>
            </tr>
        </thead>

        <tbody>
        @foreach($carreras as $carrera)
            <tr>
                <td>{{ $carrera->id }}</td>
                <td>{{ $carrera->nombre }}</td>
                <td>{{ $carrera->descripcion }}</td>

                <td>
                    <a href="{{ route('carreras.show',$carrera->id) }}" class="btn btn-info btn-sm">Ver</a>

                    <a href="{{ route('carreras.edit',$carrera->id) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('carreras.destroy',$carrera->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection