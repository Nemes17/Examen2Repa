@extends('layouts.App')
@section('content')
    <h1>Registrar Cliente</h1>
    <form action="{{ route('client.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control">
        <br>
        <label>Celular:</label>
        <input type="text" name="celular" class="form-control">
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection