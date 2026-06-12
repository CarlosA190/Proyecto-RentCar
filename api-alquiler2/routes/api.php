<?php

use App\Http\Controllers\AlquilerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;
 
Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api')->name('logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api')->name('refresh');
    Route::post('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
});
// Rutas públicas (sin autenticación — solo lectura de flota)
Route::get('vehiculos', [VehiculoController::class, 'index']);
Route::get('vehiculos/{id}', [VehiculoController::class, 'show']);

// Rutas para cualquier usuario autenticado
Route::group(['middleware' => ['auth:api']], function ($router) {
    // Alquileres: ver y crear (clientes reservan aquí)
    Route::get('alquileres', [AlquilerController::class, 'index']);
    Route::get('alquileres/{id}', [AlquilerController::class, 'show']);
    Route::post('alquileres', [AlquilerController::class, 'store']);
});

// Rutas exclusivas de administrador
Route::group(['middleware' => ['auth:api', 'is_admin']], function ($router) {
    // Gestión de vehículos (solo admin puede agregar, editar, eliminar)
    Route::post('vehiculos', [VehiculoController::class, 'store']);
    Route::post('vehiculos/{id}/imagen', [VehiculoController::class, 'uploadImagen']);
    Route::put('vehiculos/{id}', [VehiculoController::class, 'update']);
    Route::patch('vehiculos/{id}', [VehiculoController::class, 'update']);
    Route::delete('vehiculos/{id}', [VehiculoController::class, 'destroy']);

    // Gestión de alquileres (solo admin puede editar o eliminar)
    Route::put('alquileres/{id}', [AlquilerController::class, 'update']);
    Route::patch('alquileres/{id}', [AlquilerController::class, 'update']);
    Route::delete('alquileres/{id}', [AlquilerController::class, 'destroy']);
});