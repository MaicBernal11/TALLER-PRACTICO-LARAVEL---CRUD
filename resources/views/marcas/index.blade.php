@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<h1>Lista de Marcas</h1>
<a href="/marcas/create" class="btn btn-success my-4">Nueva Marca</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr class="text-center">
            <th>Nombre</th>
            <th>País Origen</th>
            <th>Logo</th>
            <th>Tipo Empresa</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($marcas as $marca)
        <tr class="text-center">
            <td>{{ $marca->nombre }}</td>
            <td>{{ $marca->pais_origen }}</td>
            <td><img src="{{ $marca->logo }}" alt="{{ $marca->nombre }} Logo" width="100"></td>
            <td>{{ $marca->tipo_empresa }}</td>
            <td>{{ $marca->estado }}</td>
            <td>
                <a href="/marcas/show/{{ $marca->id }}" class="btn btn-info">Ver</a>
                <a href="/marcas/edit/{{ $marca->id }}" class="btn btn-success">Editar</a>
                <form action="/marcas/delete/{{$marca->id}}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta marca?')">Eliminar</button>


                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>



@endsection