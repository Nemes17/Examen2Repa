@extends('layouts.App')
@section('content')
    <h1>Lista de Clientes</h1>
    <a href="{{ url('/client/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Nombre</th><th>Direccion</th><th>Celular</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($clients as $client)
        <tr>
        <td>{{ $client->id }}</td>
        <td>{{ $client->nombre }}</td>
        <td>{{ $client->direccion }}</td>
        <td>{{ $client->celular }}</td>
        <td>
        <a href="{{ url('/client/'.$client->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/client/'.$client->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/client/'.$client->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection