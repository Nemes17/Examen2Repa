@extends('layouts.App')
@section('content')
    <h1>Lista de Seguimientos</h1>
    <a href="{{ url('/tracking/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Estado</th><th>Fecha</th><th>Paquete</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($trackings as $tracking)
        <tr>
        <td>{{ $tracking->id }}</td>
        <td>{{ $tracking->estado }}</td>
        <td>{{ $tracking->fecha }}</td>
        <td>{{ $tracking->pakage->descripcion ?? '-' }}</td>
        <td>
        <a href="{{ url('/tracking/'.$tracking->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/tracking/'.$tracking->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/tracking/'.$tracking->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection