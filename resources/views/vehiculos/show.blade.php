@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="text-center">Detalle Vehiculo</h1>
    <div class="row mt-4">
        <div class="col-md-6">
            <img src="{{ $vehiculo->marca->logo }}" alt="{{ $vehiculo->marca->nombre }} Logo" class="img-fluid rounded" style="max-width: 300px;">
        </div>
        <div class="col-md-6 mt-4">
            <h2><strong>Marca:</strong> {{ $vehiculo->marca->nombre }}</h2>
            <p><strong>Modelo:</strong> {{ $vehiculo->modelo }}</p>
            <p><strong>Color:</strong> {{ $vehiculo->color }}</p>
            <p><strong>Precio:</strong> ${{ $vehiculo->precio }}</p>
            <p><strong>Kilometraje:</strong> {{ $vehiculo->kilometraje }} km</p>
            <p><strong>Estado:</strong> {{ $vehiculo->estado }}</p>
        </div>
    </div>
</div>

@endsection