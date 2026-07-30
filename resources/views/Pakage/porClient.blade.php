@extends('layouts.App')
@section('content')
    <h1>Paquetes recibidos por {{ $client->nombre }}</h1>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr><th>ID</th><th>Descripcion</th><th>Provincia</th></tr>
        </thead>
        <tbody>
        @foreach($pakages as $pakage)
        <tr>
        <td>{{ $pakage->id }}</td>
        <td>{{ $pakage->descripcion }}</td>
        <td>{{ $pakage->province->nombre ?? '-' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ url('/client') }}" class="btn btn-secondary">← Volver</a>
@endsection