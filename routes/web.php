<?php

use App\Http\Controllers\Admin\CitaController;
use App\Http\Controllers\Admin\MascotaController;
use App\Http\Controllers\Admin\PropietarioController;
use App\Http\Controllers\Admin\RecordatorioController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MisCitasController;
use App\Http\Controllers\MisMascotasController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\Veterinario\AgendaController;
use App\Http\Controllers\Veterinario\ConsultaController;
use App\Http\Controllers\Veterinario\PacienteController;
use App\Http\Controllers\Veterinario\RecetaController;
use App\Http\Controllers\Veterinario\TratamientoController;
use App\Http\Controllers\Veterinario\VacunaController;
use App\Http\Controllers\VerRecetaController;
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

        // Agenda de la clínica (RF-12, RF-14)
        Route::get('citas', [CitaController::class, 'index'])->name('citas.index');
        Route::get('citas/create', [CitaController::class, 'create'])->name('citas.create');
        Route::post('citas', [CitaController::class, 'store'])->name('citas.store');
        Route::patch('citas/{cita}/confirmar', [CitaController::class, 'confirmar'])->name('citas.confirmar');
        Route::patch('citas/{cita}/rechazar', [CitaController::class, 'rechazar'])->name('citas.rechazar');
        Route::patch('citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');

        // Recordatorios de todos los pacientes (RF-19)
        Route::get('recordatorios', [RecordatorioController::class, 'index'])->name('recordatorios.index');
    });

    // Solo veterinario: historial clínico (RN-07: solo él registra información clínica)
    Route::middleware('rol:veterinario')->group(function () {
        Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
        Route::get('pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
        Route::get('pacientes/{mascota}', [PacienteController::class, 'show'])->name('pacientes.show');
        Route::get('pacientes/{mascota}/consultas/create', [ConsultaController::class, 'create'])->name('consultas.create');
        Route::post('pacientes/{mascota}/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
        Route::get('consultas/{consulta}', [ConsultaController::class, 'show'])->name('consultas.show');
        Route::post('consultas/{consulta}/tratamientos', [TratamientoController::class, 'store'])->name('tratamientos.store');
        Route::post('consultas/{consulta}/vacunas', [VacunaController::class, 'store'])->name('vacunas.store');
        // Recetas: solo crear y guardar; no se editan (RN-08)
        Route::get('consultas/{consulta}/recetas/create', [RecetaController::class, 'create'])->name('recetas.create');
        Route::post('consultas/{consulta}/recetas', [RecetaController::class, 'store'])->name('recetas.store');
    });

    // Veterinario y dueño: ver e imprimir una receta (el dueño solo las suyas)
    Route::get('recetas/{receta}', [VerRecetaController::class, 'show'])
        ->middleware('rol:veterinario,dueno')->name('recetas.show');

    // Solo dueño de mascota: consulta de sus propias mascotas
    Route::middleware('rol:dueno')->group(function () {
        Route::get('mis-mascotas', [MisMascotasController::class, 'index'])->name('mis-mascotas.index');
        Route::get('mis-mascotas/{mascota}', [MisMascotasController::class, 'show'])->name('mis-mascotas.show');
        // Turnos del dueño (RF-13, RN-06)
        Route::get('mis-citas', [MisCitasController::class, 'index'])->name('mis-citas.index');
        Route::get('mis-citas/create', [MisCitasController::class, 'create'])->name('mis-citas.create');
        Route::post('mis-citas', [MisCitasController::class, 'store'])->name('mis-citas.store');
        Route::patch('mis-citas/{cita}/cancelar', [MisCitasController::class, 'cancelar'])->name('mis-citas.cancelar');
    });
});
