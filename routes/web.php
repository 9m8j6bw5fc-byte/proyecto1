<?php

use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\ProductoExternoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\RegistroController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::patch('/carrito/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::delete('/carrito/{producto}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::delete('/carrito', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');

Route::get('/registro', [RegistroController::class, 'showRegistro'])->name('registro');
Route::post('/registro', [RegistroController::class, 'registro'])->name('registro.submit');

Route::get('/iniciar-sesion', [RegistroController::class, 'showLogin'])->name('login');
Route::post('/iniciar-sesion', [RegistroController::class, 'login'])->name('login.submit');
Route::post('/logout', [RegistroController::class, 'logout'])->name('logout');

Route::resource('productos', ProductoController::class);

Route::get('/categorias', function () {
    return view('categorias', [
        'nombreProyecto' => 'Proyecto 1'
    ]);
});

Route::get('/ubicaciones', [UbicacionController::class, 'index'])->name('ubicaciones.index');

Route::get('/productos/{producto}/conversion', [ProductoExternoController::class, 'convertir'])->name('productos.conversion');

Route::middleware('auth')->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::patch('/carrito/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/{producto}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::delete('/carrito', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
});

