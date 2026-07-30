@extends('layouts.App')
@section('content')
    <h1>Editar Provincia</h1>
    <form action="{{ route('province.update', $province->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ $province->nombre }}">
        <br>
        <label>Departamento:</label>
        <input type="text" name="departamento" class="form-control" value="{{ $province->departamento }}">
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('province.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection