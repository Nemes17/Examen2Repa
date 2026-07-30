@extends('layouts.App')
@section('content')
    <h1>Lista de Conductores</h1>
    <a href="{{ url('/truker/create') }}" class="btn btn-primary mb-3">+ Agregar</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Nombre</th><th>Celular</th><th>Ciudad</th><th>Salario</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @foreach($trukers as $truker)
        <tr>
        <td>{{ $truker->id }}</td>
        <td>{{ $truker->nombre }}</td>
        <td>{{ $truker->celular }}</td>
        <td>{{ $truker->ciudad }}</td>
        <td>{{ $truker->salario }}</td>
        <td>
        <a href="{{ url('/truker/'.$truker->id) }}" class="btn btn-info btn-sm">Ver</a>
        <a href="{{ url('/truker/'.$truker->id.'/edit') }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ url('/truker/'.$truker->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
        <a href="{{ route('pakage.porTruker', $truker->id) }}" class="btn btn-secondary btn-sm">Ver Paquetes</a>
        </td>
        </tr>
        @endforeach
        </tbody>
    </table>
@endsection