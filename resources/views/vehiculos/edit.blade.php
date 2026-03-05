@extends('layouts.app')

@section('content')

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<h1 class="mb-4 mt-3">Editar Vehiculo</h1>

<form action="/vehiculos/update/{{ $vehiculo->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="marca_id" class="form-label">Marca</label>
        <select name="marca_id" class="form-control" required>
            <option value="{{$vehiculo->marca_id}}">{{ $vehiculo->marca->nombre }}</option>
            @foreach($marcas as $marca)
            <option value="{{ $marca->id }}">
                {{ $marca->nombre }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="modelo" class="form-label">Modelo</label>
        <input type="text" class="form-control" id="modelo" name="modelo" value="{{ $vehiculo->modelo }}" required>
    </div>
    
    <div class="mb-3">
        <label for="color" class="form-label">Color</label>
        <input type="text" class="form-control" id="color" name="color" value="{{ $vehiculo->color }}" required>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" id="precio" name="precio" value="{{ $vehiculo->precio }}" required>
    </div>
    <div class="mb-3">
        <label for="kilometraje" class="form-label">Kilometraje</label>
        <input type="number" class="form-control" id="kilometraje" name="kilometraje" value="{{ $vehiculo->kilometraje }}" required>
    </div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select">
            <option value="{{$vehiculo->estado}}">{{$vehiculo->estado}}</option>
            <option value="nuevo">Nuevo</option>
            <option value="usado">Usado</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>



@endsection