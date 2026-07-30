@extends('layouts.App')
@section('content')
    <h1>Registrar Bodega</h1>
    <form action="{{ route('warehouse.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control">
        <br>
        <label>Direccion:</label>
        <input type="text" name="direccion" class="form-control">
        <br>
        <label>Provincia:</label>
        <select name="province_id" class="form-control">
            @foreach($provinces as $province)
            <option value="{{ $province->id }}">{{ $province->nombre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-success" onclick="this.disabled=true; this.form.submit();">Guardar</button>
    </form>
@endsection