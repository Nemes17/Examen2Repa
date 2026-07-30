@extends('layouts.App')
@section('content')
    <h1>Lista de Paquetes</h1>
    <a href="{{ url('/pakage/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Descripcion</th><th>Direccion</th><th>Conductor</th><th>Provincia</th><th>Cliente</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($pakages as $pakage)
        <tr>
        <td>{{ $pakage->id }}</td>
        <td>{{ $pakage->descripcion }}</td>
        <td>{{ $pakage->direccion }}</td>
        <td>{{ $pakage->truker->nombre ?? '-' }}</td>
        <td>{{ $pakage->province->nombre ?? '-' }}</td>
        <td>{{ $pakage->client->nombre ?? '-' }}</td>
        <td>
        <a href="{{ url('/pakage/'.$pakage->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/pakage/'.$pakage->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/pakage/'.$pakage->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection