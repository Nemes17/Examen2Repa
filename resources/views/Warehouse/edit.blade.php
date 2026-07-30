@extends('layouts.App')
@section('content')
    <h1>Editar Bodega</h1>
    <form action="{{ route('warehouse.update', $warehouse->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ $warehouse->nombre }}">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control" value="{{ $warehouse->direccion }}">
        <br>
        <label>Provincia:</label>
        <select name="province_id" class="form-control">
            @foreach($provinces as $province)
            <option value="{{ $province->id }}" @selected($province->id == $warehouse->province_id)>{{ $province->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection