@extends('layouts.App')
@section('content')
    <h1>Detalle Provincia</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $province->id }}</p>
        <p><strong>Nombre:</strong> {{ $province->nombre }}</p>
        <p><strong>Departamento:</strong> {{ $province->departamento }}</p>
    </div>
    <a href="{{ url('/province') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection