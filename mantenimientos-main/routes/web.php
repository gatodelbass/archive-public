<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('mantenimientos', \App\Http\Controllers\MantenimientoController::class);

Route::get('informe', [App\Http\Controllers\InformeController::class, 'index'])->name('informe');
Route::post('generar', [App\Http\Controllers\InformeController::class, 'generar'])->name('generar');

Route::resource('indicadores', \App\Http\Controllers\IndicadorController::class);

Route::get('cumplimiento', [App\Http\Controllers\InformeController::class, 'cumplimiento'])->name('cumplimiento');
Route::post('generarCumplimiento', [App\Http\Controllers\InformeController::class, 'generarCumplimiento'])->name('generarCumplimiento');