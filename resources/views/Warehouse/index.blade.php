@extends('layouts.App')
@section('content')
    <h1>Lista de Bodegas</h1>
    <a href="{{ url('/warehouse/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Nombre</th><th>Direccion</th><th>Provincia</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($warehouses as $warehouse)
        <tr>
        <td>{{ $warehouse->id }}</td>
        <td>{{ $warehouse->nombre }}</td>
        <td>{{ $warehouse->direccion }}</td>
        <td>{{ $warehouse->province->nombre ?? '-' }}</td>
        <td>
        <a href="{{ url('/warehouse/'.$warehouse->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/warehouse/'.$warehouse->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/warehouse/'.$warehouse->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection