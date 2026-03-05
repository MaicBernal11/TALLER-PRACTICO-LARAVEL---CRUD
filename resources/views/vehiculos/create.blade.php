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

<h1 class="mb-4 mt-3">Nuevo Vehiculo</h1>

<form action="/vehiculos" method="POST">
    @csrf
    <div class="mb-3">
        <label for="marca_id" class="form-label">Marca</label>
        <select name="marca_id" class="form-control" required>
            <option value=" ">Seleccione una marca</option>
            @foreach($marcas as $marca)
            <option value="{{ $marca->id }}">
                {{ $marca->nombre }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="modelo" class="form-label">Modelo</label>
        <input type="text" class="form-control" id="modelo" name="modelo" required>
    </div>
    
    <div class="mb-3">
        <label for="color" class="form-label">Color</label>
        <input type="text" class="form-control" id="color" name="color" required>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" id="precio" name="precio" required>
    </div>
    <div class="mb-3">
        <label for="kilometraje" class="form-label">Kilometraje</label>
        <input type="number" class="form-control" id="kilometraje" name="kilometraje" required>
    </div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select">
            <option value=" ">Ingrese el estado del vehículo</option>
            <option value="nuevo">Nuevo</option>
            <option value="usado">Usado</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>



@endsection