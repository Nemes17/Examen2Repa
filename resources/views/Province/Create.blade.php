@extends('layouts.App')
@section('content')
    <h1>Registrar Provincia</h1>
    <form action="{{ route('province.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control">
        <br>
        <label>Departamento:</label>
        <input type="text" name="departamento" class="form-control">
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection