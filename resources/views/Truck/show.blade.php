@extends('layouts.App')
@section('content')
    <h1>Detalle Camion</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $truck->id }}</p>
        <p><strong>Placa:</strong> {{ $truck->placa }}</p>
        <p><strong>Cilindrada:</strong> {{ $truck->cilindrada }}</p>
        <p><strong>Modelo:</strong> {{ $truck->modelo }}</p>
        <p><strong>Conductor:</strong> {{ $truck->truker->nombre ?? '-' }}</p>
    </div>
    <a href="{{ url('/truck') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection