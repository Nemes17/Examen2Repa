@extends('layouts.App')
@section('content')
    <h1>Detalle Paquete</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $pakage->id }}</p>
        <p><strong>Descripcion:</strong> {{ $pakage->descripcion }}</p>
        <p><strong>Direccion:</strong> {{ $pakage->direccion }}</p>
        <p><strong>Conductor:</strong> {{ $pakage->truker->nombre ?? '-' }}</p>
        <p><strong>Provincia:</strong> {{ $pakage->province->nombre ?? '-' }}</p>
        <p><strong>Cliente:</strong> {{ $pakage->client->nombre ?? '-' }}</p>
    </div>
    <a href="{{ url('/pakage') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection