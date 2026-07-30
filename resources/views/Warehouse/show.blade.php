@extends('layouts.App')
@section('content')
    <h1>Detalle Bodega</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $warehouse->id }}</p>
        <p><strong>Nombre:</strong> {{ $warehouse->nombre }}</p>
        <p><strong>Direccion:</strong> {{ $warehouse->direccion }}</p>
        <p><strong>Provincia:</strong> {{ $warehouse->province->nombre ?? '-' }}</p>
    </div>
    <a href="{{ url('/warehouse') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection