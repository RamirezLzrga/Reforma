<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AportacionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [AportacionController::class, 'index'])->name('home');
Route::get('/bienvenida', [AportacionController::class, 'index'])->name('bienvenida');
Route::get('/login', [AportacionController::class, 'index'])->name('login.view');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/auth/callback', [AuthController::class, 'azureCallback'])->name('auth.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/check-counts', function() {
    return [
        'aportaciones' => \App\Models\Aportacion::count(),
        'users' => \App\Models\User::count()
    ];
});

// Rutas de Administración
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    
    // El dashboard maneja tanto la vista protegida como el callback de Office 365
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/search/aportaciones', [AdminController::class, 'searchAportaciones'])->name('admin.search.aportaciones');
        Route::get('/search/users', [AdminController::class, 'searchUsers'])->name('admin.search.users');
        Route::post('/aportaciones/{id}/status', [AdminController::class, 'updateAportacionStatus'])->name('admin.aportaciones.status');
        Route::delete('/aportaciones/{id}', [AdminController::class, 'deleteAportacion'])->name('admin.aportaciones.delete');
        Route::get('/export', [AdminController::class, 'export'])->name('admin.export');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});

// Ruta que puede ser callback o vista protegida
Route::get('/aportacion/{section?}', [AportacionController::class, 'index'])->name('aportacion.view');

// Rutas Protegidas
Route::middleware(['auth'])->group(function () {
    Route::post('/aportacion', [AportacionController::class, 'store'])->name('aportacion.store');
    Route::put('/aportacion/{id}', [AportacionController::class, 'update'])->name('aportacion.update');
    Route::get('/mis-aportaciones', [AportacionController::class, 'getUserAportaciones'])->name('aportaciones.list');
});
