<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\UserController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// 🔐 Autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🏠 Home
Route::get('/', function () {
    $products = Product::all();
    return view('home', compact('products'));
})->name('home');

Route::get('/dashboard', function () {
    $products = Product::all();
    return view('dashboard', compact('products'));
})->name('dashboard');


// 🛒 Carrito
Route::get('/carrito/agregando', function () {
    $products = Product::all();
    return view('carrito.agregar', compact('products'));
})->name('carrito.agregando');

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])->name('carrito.checkout')->middleware('auth');

// Actualizar y eliminar productos
Route::post('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::post('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');


// 🌐 Órdenes (solo usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/orders/{id}/track', [OrderController::class, 'track'])->name('orders.track');

    Route::get('/orders/{order}/card', [OrderController::class, 'card'])->name('orders.card.get');
    Route::post('/orders/{order}/card', [OrderController::class, 'card'])->name('orders.card');
    Route::post('/orders/{order}/process', [OrderController::class, 'process'])->name('orders.process');
    Route::get('/orders/{order}/ticket', [OrderController::class, 'ticket'])->name('orders.ticket');
});

// 🌟 Administradores
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('users', UserController::class); 
    Route::resource('providers', ProviderController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('reports', ReportController::class);
});

// 👤 Perfil usuario
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [UserController::class, 'update'])->name('profile.update');
});
