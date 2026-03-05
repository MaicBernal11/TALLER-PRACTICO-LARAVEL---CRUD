@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="text-center">Detalle Marca</h1>
    <div class="row mt-4">
        <div class="col-md-6">
            <img src="{{ $marca->logo }}" alt="{{ $marca->nombre }} Logo" class="img-fluid rounded" style="max-width: 300px;">
        </div>
        <div class="col-md-6 mt-4">
            <h2><strong>Nombre:</strong> {{ $marca->nombre }}</h2>
            <p><strong>País de Origen:</strong> {{ $marca->pais_origen }}</p>
            <p><strong>Año de Fundación:</strong> {{ $marca->anio_fundacion }}</p>
            <p><strong>Fundador:</strong> {{ $marca->fundador }}</p>
            <p><strong>Descripción:</strong> {{ $marca->descripcion }}</p>
            <p><strong>Tipo de Empresa:</strong> {{ $marca->tipo_empresa }}</p>
            <p><strong>Estado:</strong> {{ $marca->estado }}</p>         
        </div>
    </div>
</div>

@endsection