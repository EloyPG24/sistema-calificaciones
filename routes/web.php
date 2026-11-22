<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TemaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('grupos.index')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('grupos.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('alumnos', AlumnoController::class)->except(['show']);

    Route::get('/grupos', [GrupoController::class, 'index'])->name('grupos.index');
    Route::get('/grupos/create', [GrupoController::class, 'create'])->name('grupos.create');
    Route::post('/grupos', [GrupoController::class, 'store'])->name('grupos.store');
    Route::get('/grupos/{grupo}', [GrupoController::class, 'show'])->name('grupos.show');
    Route::get('/grupos/{grupo}/inscribir', [GrupoController::class, 'inscribirAlumnos'])->name('grupos.inscribir');
    Route::post('/grupos/{grupo}/inscribir', [GrupoController::class, 'guardarAlumnos'])->name('grupos.inscribir.store');
    Route::delete('/grupos/{grupo}/alumnos/{alumno}', [GrupoController::class, 'desinscibirAlumno'])->name('grupos.alumnos.destroy');
    Route::delete('/grupos/{grupo}', [GrupoController::class, 'destroy'])->name('grupos.destroy');

    Route::get('/grupos/{grupo}/temas', [TemaController::class, 'index'])->name('grupos.temas.index');
    Route::get('/grupos/{grupo}/temas/create', [TemaController::class, 'create'])->name('grupos.temas.create');
    Route::post('/grupos/{grupo}/temas', [TemaController::class, 'store'])->name('grupos.temas.store');
    Route::get('/grupos/{grupo}/temas/{tema}/edit', [TemaController::class, 'edit'])->name('grupos.temas.edit');
    Route::put('/grupos/{grupo}/temas/{tema}', [TemaController::class, 'update'])->name('grupos.temas.update');
    Route::delete('/grupos/{grupo}/temas/{tema}', [TemaController::class, 'destroy'])->name('grupos.temas.destroy');

    Route::get('/grupos/{grupo}/temas/{tema}/actividades', [ActividadController::class, 'index'])->name('grupos.temas.actividades.index');
    Route::get('/grupos/{grupo}/temas/{tema}/actividades/create', [ActividadController::class, 'create'])->name('grupos.temas.actividades.create');
    Route::post('/grupos/{grupo}/temas/{tema}/actividades', [ActividadController::class, 'store'])->name('grupos.temas.actividades.store');
    Route::get('/grupos/{grupo}/temas/{tema}/actividades/{actividad}/edit', [ActividadController::class, 'edit'])->name('grupos.temas.actividades.edit');
    Route::put('/grupos/{grupo}/temas/{tema}/actividades/{actividad}', [ActividadController::class, 'update'])->name('grupos.temas.actividades.update');
    Route::delete('/grupos/{grupo}/temas/{tema}/actividades/{actividad}', [ActividadController::class, 'destroy'])->name('grupos.temas.actividades.destroy');
    Route::get('/grupos/{grupo}/temas/{tema}/actividades/{actividad}/calificaciones', [CalificacionController::class, 'index'])->name('grupos.temas.actividades.calificaciones.index');
    Route::post('/grupos/{grupo}/temas/{tema}/actividades/{actividad}/calificaciones', [CalificacionController::class, 'store'])->name('grupos.temas.actividades.calificaciones.store');

    Route::get('/grupos/{grupo}/temas/{tema}/clases', [ClaseController::class, 'index'])->name('grupos.temas.clases.index');
    Route::get('/grupos/{grupo}/temas/{tema}/clases/create', [ClaseController::class, 'create'])->name('grupos.temas.clases.create');
    Route::post('/grupos/{grupo}/temas/{tema}/clases', [ClaseController::class, 'store'])->name('grupos.temas.clases.store');
    Route::get('/grupos/{grupo}/temas/{tema}/clases/{clase}', [ClaseController::class, 'show'])->name('grupos.temas.clases.show');
    Route::post('/grupos/{grupo}/temas/{tema}/clases/{clase}/asistencia', [ClaseController::class, 'guardarAsistencia'])->name('grupos.temas.clases.asistencia');

    Route::get('/grupos/{grupo}/reportes', [ReporteController::class, 'index'])->name('grupos.reportes.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
