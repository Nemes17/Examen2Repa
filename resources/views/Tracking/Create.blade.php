@extends('layouts.App')
@section('content')
    <h1>Registrar Seguimiento</h1>
    <form action="{{ route('tracking.store') }}" method="POST">
        @csrf
        <label>Estado:</label>
        <input type="text" name="estado" class="form-control">
        <br>
        <label>Fecha:</label>
        <input type="date" name="fecha" class="form-control">
        <br>
        <label>Paquete:</label>
        <select name="pakage_id" class="form-control">
            @foreach($pakages as $pakage)
            <option value="{{ $pakage->id }}">{{ $pakage->descripcion }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection