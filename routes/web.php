<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;

Route::get('/', function () {
    return redirect()->route('estudiantes.index');
});

// Rutas para exportación
Route::get('estudiantes/export/pdf', [EstudianteController::class, 'exportPdf'])->name('estudiantes.export.pdf');
Route::get('estudiantes/export/excel', [EstudianteController::class, 'exportExcel'])->name('estudiantes.export.excel');

// Ruta de tipo resource para el CRUD de estudiantes
Route::resource('estudiantes', EstudianteController::class);
