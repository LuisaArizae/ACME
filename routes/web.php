<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\VehiculoController;

Route::resource('vehiculos', VehiculoController::class);

use App\Http\Controllers\PersonaController;

Route::resource('personas', PersonaController::class);

Route::get('/informes', [App\Http\Controllers\InformeController::class, 'index'])->name('informes.index');
Route::get('/informes/exportar-excel', [App\Http\Controllers\InformeController::class, 'exportarExcel'])->name('informes.exportarExcel');

Route::get('/vehiculos/export/csv', [VehiculoController::class, 'exportCSV'])->name('vehiculos.export.csv');

use App\Http\Controllers\InformeController;

Route::get('/informes/export/csv', [InformeController::class, 'exportCSV'])->name('informes.export.csv');

