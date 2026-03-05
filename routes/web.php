<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\VehiculoController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/marcas', [MarcaController::class, 'index']); 
Route::get('/marcas/create', [MarcaController::class, 'create']);
Route::post('/marcas', [MarcaController::class, 'store']);
Route::get('/marcas/show/{marca}', [MarcaController::class, 'show']);
Route::get('/marcas/edit/{marca}', [MarcaController::class, 'edit']);
Route::put('/marcas/update/{marca}', [MarcaController::class, 'update']); 
Route::delete('/marcas/delete/{marca}', [MarcaController::class, 'destroy']); 


//ROUTES VEHICULOS

Route::get('/vehiculos', [VehiculoController::class, 'index']); 
Route::get('/vehiculos/create', [VehiculoController::class, 'create']);
Route::post('/vehiculos', [VehiculoController::class, 'store']);
Route::get('/vehiculos/show/{vehiculo}', [VehiculoController::class, 'show']); 
Route::get('/vehiculos/edit/{vehiculo}', [VehiculoController::class, 'edit']);
Route::put('/vehiculos/update/{vehiculo}', [VehiculoController::class, 'update']);
Route::delete('/vehiculos/delete/{vehiculo}', [VehiculoController::class, 'destroy']); 
