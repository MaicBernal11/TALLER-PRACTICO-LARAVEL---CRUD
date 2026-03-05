@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<h1>Lista de Vehiculos</h1>
<a href="/vehiculos/create" class="btn btn-success my-4">Nuevo Vehiculo</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr class="text-center">
            <th>Marca</th>
            <th>Modelo</th>
            <th>Precio</th>
            <th>Kilometraje</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehiculos as $vehiculo)
        <tr class="text-center">

            <td>{{ $vehiculo->marca->nombre }}</td>
            <td>{{ $vehiculo->modelo }}</td>
            <td>{{ $vehiculo->precio }}</td>
            <td>{{ $vehiculo->kilometraje }} km</td>
            <td>{{ $vehiculo->estado }}</td>
            <td>
                <a href="/vehiculos/show/{{ $vehiculo->id }}" class="btn btn-info">Ver</a>
                <a href="/vehiculos/edit/{{ $vehiculo->id }}" class="btn btn-success">Editar</a>
                <form action="/vehiculos/delete/{{$vehiculo->id}}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este vehículo?')">Eliminar</button>


                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>



@endsection