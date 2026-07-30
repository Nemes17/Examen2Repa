@extends('layouts.App')
@section('content')
    <h1>Lista de Camiones</h1>
    <a href="{{ url('/truck/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Placa</th><th>Cilindrada</th><th>Modelo</th><th>Conductor</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($trucks as $truck)
        <tr>
        <td>{{ $truck->id }}</td>
        <td>{{ $truck->placa }}</td>
        <td>{{ $truck->cilindrada }}</td>
        <td>{{ $truck->modelo }}</td>
        <td>{{ $truck->truker->nombre ?? '-' }}</td>
        <td>
        <a href="{{ url('/truck/'.$truck->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/truck/'.$truck->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/truck/'.$truck->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection