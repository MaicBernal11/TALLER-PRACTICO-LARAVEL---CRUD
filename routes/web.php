<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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
});

require __DIR__ . '/auth.php';
