@extends('layouts.App')
@section('content')
    <h1>Detalle Seguimiento</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $tracking->id }}</p>
        <p><strong>Estado:</strong> {{ $tracking->estado }}</p>
        <p><strong>Fecha:</strong> {{ $tracking->fecha }}</p>
        <p><strong>Paquete:</strong> {{ $tracking->pakage->descripcion ?? '-' }}</p>
    </div>
    <a href="{{ url('/tracking') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection