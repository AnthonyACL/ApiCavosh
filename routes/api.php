<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('test', function () {
    return response()->json([
        'status'=> 'Funciona Correctamente',
    ]);
});

//Importación de controladores
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\DistritoController;
use App\Http\Controllers\FavoritoController;

//Rutas de usuario
Route::post('/usuarios/registrar', [UsuarioController::class, 'registrar']);
Route::post('/usuarios/login', [UsuarioController::class, 'login']);
Route::post('/usuarios/logout/{id}', [UsuarioController::class, 'logout']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'actualizar']);

//Rutas de productos
Route::get('/productos', [ProductoController::class, 'listar']);
Route::get('/productos/{id}', [ProductoController::class, 'detalle']);

//Rutas de localidades y distritos
Route::get('/locales', [LocalController::class, 'listar']);
Route::get('/distritos', [DistritoController::class, 'listar']);

//Rutas de favoritos
Route::post('/favoritos', [FavoritoController::class, 'agregar']);
Route::get('/favoritos/{idUsuario}', [FavoritoController::class, 'listar']);
Route::delete('/favoritos', [FavoritoController::class, 'eliminar']);
