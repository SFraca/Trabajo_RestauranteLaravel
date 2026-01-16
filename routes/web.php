<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlatoController;
use App\Http\Controllers\EmpresaDeliveryController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/platos', [PlatoController::class, 'index'])->name('platos.index');
Route::post('/platos/add/{id}', [PlatoController::class, 'addToCart'])->name('platos.add');

Route::get('/empresas', [EmpresaDeliveryController::class, 'index'])->name('empresas.index');

Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');

Route::get('/cliente/create', [ClienteController::class, 'create'])->name('cliente.create');
Route::post('/cliente/store', [ClienteController::class, 'store'])->name('cliente.store');

Route::get('/fin-pedido', function () {
    return view('fin_pedido');
})->name('fin_pedido');
