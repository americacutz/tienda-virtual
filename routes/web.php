<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TiendaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
});

//Ruta de Login, Registro, Cerrar Sesión
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Ruta de landing page
Route::get('/landing', function () {
    return view('landing'); 
});

//Ruta de Perfil
Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth');

// Mostrar productos del usuario
Route::get('/profile/products', [ProductoController::class, 'userProducts'])->middleware('auth')->name('profile.products');

// Rutas para el CRUD de los productos
Route::middleware('auth')->group(function () {
    //Vista de Listado de productos del usuario
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    //Ruta para crear producto
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    //Ruta para editar y actualizar producto
    Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
    //Ruta para eliminar producto
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    //Ruta para detalle producto
    Route::get('productos/{id}', [ProductoController::class, 'show'])->name('productos.show');
});

Route::get('/animacion', function () {
    return view('animacion');
})->name('animacion');

// Ruta para la tienda principal (mostrar todos los productos)
Route::get('/tienda', [TiendaController::class, 'index'])->name('tienda');

Route::get('/acerca', function () {
    return view('acerca');  // Esto buscará el archivo resources/views/acerca.blade.php
});
