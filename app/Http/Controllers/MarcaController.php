<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marcas = Marca::all();
        return view('marcas.index', compact('marcas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('marcas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'pais_origen' => 'required',
            'anio_fundacion' => 'required',
            'fundador' => 'required',
            'logo' => 'required',
            'descripcion' => 'required',
            'tipo_empresa' => 'required',
            'estado' => 'required',
        ]);

        //INSERT CON eloquent
        Marca::create($request->all());
        //REDIRECCIONAMIENTO CON MENSAJE DE ESTADO
        return redirect('/marcas')->with('success', 'Marca creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Marca $marca)
    {
        return view('marcas.show', compact('marca'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca'));
    }

    /**
     * Update the specified resource in storage.
     */
    // REQUEST: ES LA INFORMACION QUE SE ENVIA DESDE EL FORMULARIO
    // $request: OBTIENE TODA LA INFORMACION DEL FORMULARIO
    // Empleado: ES EL MODELO QUE REPRESENTA LA TABLA EMPLEADOS EN LA BASE DE DATOS
    // $empleado: ES EL REGISTRO QUE SE VA A ACTUALIZAR, SE OBTIENE POR EL ID EN LA RUTA
    public function update(Request $request, Marca $marca)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'pais_origen' => 'required', 
            'anio_fundacion' => 'required',
            'fundador' => 'required',
            'logo' => 'required',
            'descripcion' => 'required',
            'tipo_empresa' => 'required',
            'estado' => 'required',
        ]);

        //ACTUALIZAR EL REGISTRO CON ELOQUENT
        $marca->update($data);

        //REDIRECCIONAMIENTO CON MENSAJE DE ESTADO
        return redirect('/marcas')->with('success', 'Marca actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect('/marcas')->with('success', 'Marca eliminada exitosamente.');
    }
}
