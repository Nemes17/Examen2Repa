@extends('layouts.App')
@section('content')
    <h1>Editar Conductor</h1>
    <form action="{{ route('truker.update', $truker->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ $truker->nombre }}">
        <br>
        <label>Celular:</label>
        <input type="text" name="celular" class="form-control" value="{{ $truker->celular }}">
        <br>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" class="form-control" value="{{ $truker->ciudad }}">
        <br>
        <label>Salario:</label>
        <input type="number" step="0.01" name="salario" class="form-control" value="{{ $truker->salario }}">
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('truker.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection