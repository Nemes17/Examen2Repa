@extends('layouts.App')
@section('content')
    <h1>Camiones, Conductores y Paquetes</h1>
    @foreach($trucks as $truck)
    <div class="card p-3 mb-3">
        <p><strong>Placa:</strong> {{ $truck->placa }} — <strong>Conductor:</strong> {{ $truck->truker->nombre ?? 'Sin conductor' }}</p>
        <p><strong>Paquetes de este conductor:</strong></p>
        <ul>
        @forelse($truck->truker->pakages ?? [] as $pakage)
            <li>{{ $pakage->descripcion }}</li>
        @empty
            <li>Sin paquetes</li>
        @endforelse
        </ul>
    </div>
    @endforeach
@endsection