<?php

use App\Http\Controllers\Admin\MascotaController;
use App\Http\Controllers\Admin\PropietarioController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MisMascotasController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

// La página principal lleva al panel (o al login si no hay sesión)
Route::redirect('/', '/panel');

// Rutas para visitantes sin sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'iniciarSesion']);
    Route::get('/registro', [RegistroController::class, 'mostrarFormulario'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registrar']);
});

// Rutas para cualquier usuario con sesión iniciada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    // Solo administrador
    Route::middleware('rol:admin')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
        Route::patch('usuarios/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])
            ->name('usuarios.estado');

        // Propietarios y sus mascotas
        Route::resource('propietarios', PropietarioController::class)->except(['destroy']);
        Route::get('propietarios/{propietario}/mascotas/create', [MascotaController::class, 'create'])
            ->name('mascotas.create');
        Route::post('propietarios/{propietario}/mascotas', [MascotaController::class, 'store'])
            ->name('mascotas.store');
        Route::get('mascotas/{mascota}/edit', [MascotaController::class, 'edit'])->name('mascotas.edit');
        Route::put('mascotas/{mascota}', [MascotaController::class, 'update'])->name('mascotas.update');
    });

    // Solo dueño de mascota: consulta de sus propias mascotas
    Route::middleware('rol:dueno')->group(function () {
        Route::get('mis-mascotas', [MisMascotasController::class, 'index'])->name('mis-mascotas.index');
        Route::get('mis-mascotas/{mascota}', [MisMascotasController::class, 'show'])->name('mis-mascotas.show');
    });
});
