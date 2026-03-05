<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Marca;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $vehiculos = Vehiculo::with('marca')->get();
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $marcas = Marca::all();
        return view('vehiculos.create', compact('marcas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'marca_id' => 'required',
            'modelo' => 'required',
            'color' => 'required',
            'precio' => 'required',
            'kilometraje' => 'required',
            'estado' => 'required',
        ]);

        //INSERT CON eloquent
        Vehiculo::create($request->all());
        //REDIRECCIONAMIENTO CON MENSAJE DE ESTADO
        return redirect('/vehiculos')->with('success', 'Vehículo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo)
    {
        $marca = $vehiculo->marca; // Obtener la marca asociada al vehículo
        return view('vehiculos.show', compact('vehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehiculo $vehiculo)
    {
        $marcas = Marca::all();
        return view('vehiculos.edit', compact('vehiculo', 'marcas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $data = $request->validate([
            'marca_id' => 'required',
            'modelo' => 'required',
            'color' => 'required',
            'precio' => 'required',
            'kilometraje' => 'required',
            'estado' => 'required',
        ]);

        //UPDATE CON eloquent
        $vehiculo->update($data);
        //REDIRECCIONAMIENTO CON MENSAJE DE ESTADO
        return redirect('/vehiculos')->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo)
    {
         $vehiculo->delete();
        return redirect('/vehiculos')->with('success', 'Vehículo eliminado exitosamente.');
    }
}
