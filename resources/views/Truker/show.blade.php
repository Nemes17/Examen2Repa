@extends('layouts.App')
@section('content')
    <h1>Detalle Conductor</h1>
    <div class="card p-4">
        <p><strong>ID:</strong> {{ $truker->id }}</p>
        <p><strong>Nombre:</strong> {{ $truker->nombre }}</p>
        <p><strong>Celular:</strong> {{ $truker->celular }}</p>
        <p><strong>Ciudad:</strong> {{ $truker->ciudad }}</p>
        <p><strong>Salario:</strong> {{ $truker->salario }}</p>
    </div>
    <a href="{{ url('/truker') }}" class="btn btn-secondary mt-3">← Volver</a>
@endsection