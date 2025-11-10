<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificacionController;

Route::get('/', function () {
    return redirect('/admin');
});

Auth::routes();

Route::get('/home', [AdminController::class, 'index'])->name('admin.index.home')->middleware('auth');
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index')->middleware('auth');

// Rutas para Google Calendar API
Route::get('auth/google', [GoogleCalendarController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleCalendarController::class, 'handleGoogleCallback']);

// ============================================
// RUTAS DE EQUIPOS
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('equipos', [EquipoController::class, 'index'])
        ->name('equipos.index')
        ->middleware('can:equipos.index');
        
    Route::get('equipos/create', [EquipoController::class, 'create'])
        ->name('equipos.create')
        ->middleware('can:equipos.create');
        
    Route::post('equipos', [EquipoController::class, 'store'])
        ->name('equipos.store')
        ->middleware('can:equipos.store');
        
    Route::get('equipos/{equipo}', [EquipoController::class, 'show'])
        ->name('equipos.show')
        ->middleware('can:equipos.show');
        
    Route::get('equipos/{equipo}/edit', [EquipoController::class, 'edit'])
        ->name('equipos.edit')
        ->middleware('can:equipos.edit');
        
    Route::put('equipos/{equipo}', [EquipoController::class, 'update'])
        ->name('equipos.update')
        ->middleware('can:equipos.update');
        
    Route::delete('equipos/{equipo}', [EquipoController::class, 'destroy'])
        ->name('equipos.destroy')
        ->middleware('can:equipos.destroy');
});

// ============================================
// RUTAS DE PRÉSTAMOS
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('prestamos', [PrestamoController::class, 'index'])
        ->name('prestamos.index')
        ->middleware('can:prestamos.index');
        
    Route::get('prestamos/create', [PrestamoController::class, 'create'])
        ->name('prestamos.create')
        ->middleware('can:prestamos.create');
        
    Route::post('prestamos', [PrestamoController::class, 'store'])
        ->name('prestamos.store')
        ->middleware('can:prestamos.store');
        
    Route::get('prestamos/{prestamo}', [PrestamoController::class, 'show'])
        ->name('prestamos.show')
        ->middleware('can:prestamos.show');
        
    Route::get('prestamos/{prestamo}/edit', [PrestamoController::class, 'edit'])
        ->name('prestamos.edit')
        ->middleware('can:prestamos.edit');
        
    Route::put('prestamos/{prestamo}', [PrestamoController::class, 'update'])
        ->name('prestamos.update')
        ->middleware('can:prestamos.update');
        
    Route::delete('prestamos/{prestamo}', [PrestamoController::class, 'destroy'])
        ->name('prestamos.destroy')
        ->middleware('can:prestamos.destroy');
});

// ============================================
// RUTAS DE DEVOLUCIONES
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('devoluciones', [DevolucionController::class, 'index'])
        ->name('devoluciones.index')
        ->middleware('can:devoluciones.index');
        
    Route::post('devoluciones/{prestamo}/devolver', [DevolucionController::class, 'devolver'])
        ->name('devoluciones.devolver')
        ->middleware('can:devoluciones.devolver');
});

// ============================================
// RUTAS DE CONFIGURACIONES
// ============================================
Route::middleware(['auth'])->prefix('Admin')->group(function () {
    Route::get('configuraciones', [ConfiguracionController::class, 'index'])
        ->name('admin.configuracion.index')
        ->middleware('can:admin.configuracion.index');
        
    Route::get('configuraciones/create', [ConfiguracionController::class, 'create'])
        ->name('admin.configuracion.create')
        ->middleware('can:admin.configuracion.create');
        
    Route::post('configuraciones/create', [ConfiguracionController::class, 'store'])
        ->name('admin.configuracion.store')
        ->middleware('can:admin.configuracion.store');
        
    Route::get('configuraciones/{id}', [ConfiguracionController::class, 'show'])
        ->name('admin.configuracion.show')
        ->middleware('can:admin.configuracion.show');
        
    Route::get('configuraciones/{id}/edit', [ConfiguracionController::class, 'edit'])
        ->name('admin.configuracion.edit')
        ->middleware('can:admin.configuracion.edit');
        
    Route::put('configuraciones/{id}', [ConfiguracionController::class, 'update'])
        ->name('admin.configuracion.update')
        ->middleware('can:admin.configuracion.update');
        
    Route::delete('configuraciones/{id}', [ConfiguracionController::class, 'destroy'])
        ->name('admin.configuracion.destroy')
        ->middleware('can:admin.configuracion.destroy');
});

// ============================================
// RUTAS DE ROLES
// ============================================
Route::middleware(['auth'])->prefix('Admin')->group(function () {
    Route::get('roles', [RoleController::class, 'index'])
        ->name('admin.roles.index')
        ->middleware('can:admin.roles.index');
        
    Route::get('roles/create', [RoleController::class, 'create'])
        ->name('admin.roles.create')
        ->middleware('can:admin.roles.create');
        
    Route::post('roles/create', [RoleController::class, 'store'])
        ->name('admin.roles.store')
        ->middleware('can:admin.roles.store');
        
    Route::get('roles/{id}', [RoleController::class, 'show'])
        ->name('admin.roles.show')
        ->middleware('can:admin.roles.show');
        
    Route::get('roles/{id}/asignar', [RoleController::class, 'asignar_roles'])
        ->name('admin.roles.asignar')
        ->middleware('can:admin.roles.asignar_roles');

    Route::put('roles/asignar/{id}', [RoleController::class, 'update_asignar'])
        ->name('admin.roles.update_asignar')
        ->middleware('can:admin.roles.update_asignar');
        
    Route::get('roles/{id}/edit', [RoleController::class, 'edit'])
        ->name('admin.roles.edit')
        ->middleware('can:admin.roles.edit');
        
    Route::put('roles/{id}', [RoleController::class, 'update'])
        ->name('admin.roles.update')
        ->middleware('can:admin.roles.update');
        
    Route::delete('roles/{id}', [RoleController::class, 'destroy'])
        ->name('admin.roles.destroy')
        ->middleware('can:admin.roles.destroy');
});

// ============================================
// RUTAS DE USUARIOS
// ============================================
Route::middleware(['auth'])->prefix('Admin')->group(function () {
    Route::get('usuarios', [UsuarioController::class, 'index'])
        ->name('admin.usuarios.index')
        ->middleware('can:admin.usuarios.index');
        
    Route::get('usuarios/create', [UsuarioController::class, 'create'])
        ->name('admin.usuarios.create')
        ->middleware('can:admin.usuarios.create');
        
    Route::post('usuarios/create', [UsuarioController::class, 'store'])
        ->name('admin.usuarios.store')
        ->middleware('can:admin.usuarios.store');
        
    Route::get('usuarios/{id}', [UsuarioController::class, 'show'])
        ->name('admin.usuarios.show')
        ->middleware('can:admin.usuarios.show');
        
    Route::get('usuarios/{id}/edit', [UsuarioController::class, 'edit'])
        ->name('admin.usuarios.edit')
        ->middleware('can:admin.usuarios.edit');
        
    Route::put('usuarios/{id}', [UsuarioController::class, 'update'])
        ->name('admin.usuarios.update')
        ->middleware('can:admin.usuarios.update');
        
    Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy'])
        ->name('admin.usuarios.destroy')
        ->middleware('can:admin.usuarios.destroy');
});

// ============================================
// RUTAS DE NOTIFICACIONES
// ============================================
Route::middleware(['auth'])->prefix('Admin')->group(function () {
    Route::get('notificaciones', [NotificacionController::class, 'index'])
        ->name('admin.notificaciones.index')
        ->middleware('can:notificaciones.index');
});

// ============================================
// RUTAS DE REPORTES
// ============================================
Route::middleware(['auth'])->prefix('Admin')->group(function () {
    Route::get('reportes', [App\Http\Controllers\ReporteController::class, 'index'])
        ->name('admin.reportes.index')
        ->middleware('can:reportes.index');
        
    Route::get('reportes/pendientes', [App\Http\Controllers\ReporteController::class, 'pendientes'])
        ->name('admin.reportes.pendientes')
        ->middleware('can:reportes.pendientes');
        
    Route::get('reportes/historico', [App\Http\Controllers\ReporteController::class, 'historico'])
        ->name('admin.reportes.historico')
        ->middleware('can:reportes.historico');
        
    Route::post('reportes/filtrar', [App\Http\Controllers\ReporteController::class, 'filtrar'])
        ->name('admin.reportes.filtrar')
        ->middleware('can:reportes.filtrar');
});