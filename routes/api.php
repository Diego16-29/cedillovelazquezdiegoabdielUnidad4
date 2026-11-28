<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ClienteApiController;
use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\Api\VentaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint público de estado del servicio API REST y nodo del clúster
Route::get('/status', function () {
    return response()->json([
        'status' => 'online',
        'system' => 'SIGE - Sistema Integral de Gestión Empresarial',
        'version' => '1.1.0-cloud',
        'node' => env('APP_NODE_NAME', gethostname()),
        'load_balancer' => request()->header('X-Load-Balancer', 'direct'),
        'secure_https' => request()->isSecure(),
        'timestamp' => now()->toIso8601String(),
    ]);
})->name('api.status');

// Endpoint público para obtener token Bearer mediante Laravel Sanctum
Route::post('/login', [AuthApiController::class, 'login'])
    ->middleware('throttle:login')
    ->name('api.login');

// Endpoints protegidos mediante Laravel Sanctum
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');

    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data' => $request->user()->load('role'),
        ]);
    })->name('api.user');

    // PRODUCTOS REST API
    Route::get('/productos', [ProductoApiController::class, 'index'])->name('api.productos.index');
    Route::get('/productos/{id}', [ProductoApiController::class, 'show'])->name('api.productos.show');
    Route::post('/productos', [ProductoApiController::class, 'store'])->name('api.productos.store');
    Route::put('/productos/{id}', [ProductoApiController::class, 'update'])->name('api.productos.update');
    Route::delete('/productos/{id}', [ProductoApiController::class, 'destroy'])->name('api.productos.destroy');

    // CLIENTES REST API
    Route::get('/clientes', [ClienteApiController::class, 'index'])->name('api.clientes.index');
    Route::get('/clientes/{id}', [ClienteApiController::class, 'show'])->name('api.clientes.show');
    Route::post('/clientes', [ClienteApiController::class, 'store'])->name('api.clientes.store');
    Route::put('/clientes/{id}', [ClienteApiController::class, 'update'])->name('api.clientes.update');
    Route::delete('/clientes/{id}', [ClienteApiController::class, 'destroy'])->name('api.clientes.destroy');

    // VENTAS REST API
    Route::get('/ventas', [VentaApiController::class, 'index'])->name('api.ventas.index');
    Route::get('/ventas/{id}', [VentaApiController::class, 'show'])->name('api.ventas.show');
    Route::post('/ventas', [VentaApiController::class, 'store'])->name('api.ventas.store');
});
