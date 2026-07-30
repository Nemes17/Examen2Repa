@extends('layouts.App')
@section('content')
    <h1>Lista de Provincias</h1>
    <a href="{{ url('/province/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Nombre</th><th>Departamento</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($provinces as $province)
        <tr>
        <td>{{ $province->id }}</td>
        <td>{{ $province->nombre }}</td>
        <td>{{ $province->departamento }}</td>
        <td>
        <a href="{{ url('/province/'.$province->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/province/'.$province->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/province/'.$province->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection