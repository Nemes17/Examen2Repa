@extends('layouts.App')
@section('content')
    <h1>Paquetes entregados por {{ $truker->nombre }}</h1>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Descripcion</th><th>Direccion</th></tr>
        </thead>
        <tbody>
        @foreach($pakages as $pakage)
        <tr>
        <td>{{ $pakage->id }}</td>
        <td>{{ $pakage->descripcion }}</td>
        <td>{{ $pakage->direccion }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ url('/truker') }}" class="btn btn-secondary">← Volver</a>
@endsection