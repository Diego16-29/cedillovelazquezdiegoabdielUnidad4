<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Web\ClienteController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\InventarioController;
use App\Http\Controllers\Web\ProductoController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\UsuarioController;
use App\Http\Controllers\Web\VentaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard y demostración de Web Services externos
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/correo-prueba', [DashboardController::class, 'enviarCorreoPrueba'])->name('dashboard.correo-prueba');

    // Módulo de Usuarios (Exclusivo para Administradores)
    Route::middleware('role:administrador')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show']);
        Route::patch('/usuarios/{usuario}/toggle-activo', [UsuarioController::class, 'toggleActivo'])->name('usuarios.toggle-activo');
    });

    // Módulo de Clientes
    Route::resource('clientes', ClienteController::class);

    // Módulo de Productos y Categorías
    Route::resource('productos', ProductoController::class);
    Route::post('/categorias', [ProductoController::class, 'storeCategoria'])->name('categorias.store');

    // Módulo de Inventario
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');

    // Módulo de Ventas
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/ventas/{venta}/pdf', [VentaController::class, 'descargarComprobantePdf'])->name('ventas.pdf');

    // Módulo de Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/exportar/pdf', [ReporteController::class, 'exportarPdf'])->name('reportes.pdf');
    Route::get('/reportes/exportar/excel', [ReporteController::class, 'exportarExcel'])->name('reportes.excel');
});
