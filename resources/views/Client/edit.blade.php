@extends('layouts.App')
@section('content')
    <h1>Editar Cliente</h1>
    <form action="{{ route('client.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ $client->nombre }}">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control" value="{{ $client->direccion }}">
        <br>
        <label>Celular:</label>
        <input type="text" name="celular" class="form-control" value="{{ $client->celular }}">
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('client.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection