@extends('layouts.App')
@section('content')
    <h1>Registrar Paquete</h1>
    <form action="{{ route('pakage.store') }}" method="POST">
        @csrf
        <label>Descripcion:</label>
        <input type="text" name="descripcion" class="form-control">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control">
        <br>
        <label>Conductor:</label>
        <select name="truker_id" class="form-control">
            @foreach($trukers as $truker)
            <option value="{{ $truker->id }}">{{ $truker->nombre }}</option>
            @endforeach
        </select>
        <br>
        <label>Provincia:</label>
        <select name="province_id" class="form-control">
            @foreach($provinces as $province)
            <option value="{{ $province->id }}">{{ $province->nombre }}</option>
            @endforeach
        </select>
        <br>
        <label>Cliente:</label>
        <select name="client_id" class="form-control">
            @foreach($clients as $client)
            <option value="{{ $client->id }}">{{ $client->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection