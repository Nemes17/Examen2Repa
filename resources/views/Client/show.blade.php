@extends('layouts.App')
@section('content')
    <h1>Detalle Cliente</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $client->id }}</p>
        <p><strong>Nombre:</strong> {{ $client->nombre }}</p>
        <p><strong>Direccion:</strong> {{ $client->direccion }}</p>
        <p><strong>Celular:</strong> {{ $client->celular }}</p>
    </div>
    <a href="{{ url('/client') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection