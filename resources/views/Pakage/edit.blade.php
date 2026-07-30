@extends('layouts.App')
@section('content')
    <h1>Editar Paquete</h1>
    <form action="{{ route('pakage.update', $pakage->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Descripcion:</label>
        <input type="text" name="descripcion" class="form-control" value="{{ $pakage->descripcion }}">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control" value="{{ $pakage->direccion }}">
        <br>
        <label>Conductor:</label>
        <select name="truker_id" class="form-control">
            @foreach($trukers as $truker)
            <option value="{{ $truker->id }}" @selected($truker->id == $pakage->truker_id)>{{ $truker->nombre }}</option>
            @endforeach
        </select>
        <br>
        <label>Provincia:</label>
        <select name="province_id" class="form-control">
            @foreach($provinces as $province)
            <option value="{{ $province->id }}" @selected($province->id == $pakage->province_id)>{{ $province->nombre }}</option>
            @endforeach
        </select>
        <br>
        <label>Cliente:</label>
        <select name="client_id" class="form-control">
            @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected($client->id == $pakage->client_id)>{{ $client->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('pakage.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection