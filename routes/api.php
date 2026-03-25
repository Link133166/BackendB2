<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PerfilController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("/productos", [ProductoController::class, "listado"]);
Route::get("/productos/{id}", [ProductoController::class, "obtener"]);
Route::post("/productos", [ProductoController::class, "agregar"]);
Route::put("/productos/{id}", [ProductoController::class, "modificar"]);
Route::delete("/productos/{id}", [ProductoController::class, "eliminar"]);

Route::get('/perfil', [PerfilController::class, 'obtener']);
Route::post('/perfil/{id}', [PerfilController::class, 'actualizar']);