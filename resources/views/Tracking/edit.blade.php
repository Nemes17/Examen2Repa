@extends('layouts.App')
@section('content')
    <h1>Editar Seguimiento</h1>
    <form action="{{ route('tracking.update', $tracking->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Estado:</label>
        <input type="text" name="estado" class="form-control" value="{{ $tracking->estado }}">
        <br>
        <label>Fecha:</label>
        <input type="date" name="fecha" class="form-control" value="{{ $tracking->fecha }}">
        <br>
        <label>Paquete:</label>
        <select name="pakage_id" class="form-control">
            @foreach($pakages as $pakage)
            <option value="{{ $pakage->id }}" @selected($pakage->id == $tracking->pakage_id)>{{ $pakage->descripcion }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit" class="btn btn-warning" onclick="this.disabled=true; this.form.submit();">Actualizar</button>
        <a href="{{ route('tracking.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection