@extends('layouts.app')

@section('content')


    <h1 class="mb-4 mt-3">Formulario Editar Marca</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/marcas/update/{{ $marca->id}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $marca->nombre }}" required>
        </div>
        <div class="mb-3">
            <label for="pais_origen" class="form-label">País de Origen</label>
            <input type="text" class="form-control" id="pais_origen" name="pais_origen" value="{{ $marca->pais_origen }}" required>  
        </div>
        <div class="mb-3">
            <label for="anio_fundacion" class="form-label">Año de Fundación</label>
            <input type="number" class="form-control" id="anio_fundacion" name="anio_fundacion" value="{{ $marca->anio_fundacion }}" required>
        </div>  
        <div class="mb-3">
            <label for="fundador" class="form-label">Fundador</label>
            <input type="text" class="form-control" id="fundador" name="fundador" value="{{ $marca->fundador }}" required> 
        </div>
        <div class="mb-3">
            <label for="logo" class="form-label">Logo (URL)</label>
            <input type="text" class="form-control" id="logo" name="logo" value="{{ $marca->logo }}" required> 
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required>{{ $marca->descripcion }}</textarea>
        </div>
        <div class="mb-3">
            <label for="tipo_empresa" class="form-label">Tipo de Empresa</label>
            <select name="tipo_empresa" id="tipo_empresa" class="form-select">
                <option value="{{$marca->tipo_empresa}}">{{$marca->tipo_empresa}}</option>
                <option value="lujo">Lujo</option>
                <option value="deportiva">Deportiva</option>
                <option value="comercial">Comercial</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select">
                <option value="{{$marca->estado}}">{{$marca->estado}}</option>
                <option value="activa">Activa</option>
                <option value="inactiva">Inactiva</option> 
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>



@endsection