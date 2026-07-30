@extends('layouts.App')
@section('content')
    <h1>Registrar Conductor</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('truker.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control">
        <br>
        <label>Celular:</label>
        <input type="text" name="celular" class="form-control">
        <br>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" class="form-control">
        <br>
        <label>Salario:</label>
        <input type="number" step="0.01" name="salario" class="form-control">
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection