@extends('layouts.App')
@section('content')
    <h1>Editar Camion</h1>
    <form action="{{ route('truck.update', $truck->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Placa:</label>
        <input type="text" name="placa" class="form-control" value="{{ $truck->placa }}">
        <br>
        <label>Cilindrada:</label>
        <input type="text" name="cilindrada" class="form-control" value="{{ $truck->cilindrada }}">
        <br>
        <label>Modelo:</label>
        <input type="text" name="modelo" class="form-control" value="{{ $truck->modelo }}">
        <br>
        <label>Conductor:</label>
        <select name="truker_id" class="form-control">
            @foreach($trukers as $truker)
            <option value="{{ $truker->id }}" @selected($truker->id == $truck->truker_id)>{{ $truker->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('truck.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection