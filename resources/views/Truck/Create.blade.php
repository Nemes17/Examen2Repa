@extends('layouts.App')
@section('content')
    <h1>Registrar Camion</h1>
    <form action="{{ route('truck.store') }}" method="POST">
        @csrf
        <label>Placa:</label>
        <input type="text" name="placa" class="form-control">
        <br>
        <label>Cilindrada:</label>
        <input type="text" name="cilindrada" class="form-control">
        <br>
        <label>Modelo:</label>
        <input type="text" name="modelo" class="form-control">
        <br>
        <label>Conductor:</label>
        <select name="truker_id" class="form-control">
            @foreach($trukers as $truker)
            <option value="{{ $truker->id }}">{{ $truker->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection