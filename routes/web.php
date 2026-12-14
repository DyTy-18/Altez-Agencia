<?php

use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
Route::get('/servicios/{slug}', [ServicioController::class, 'show'])->name('servicio');
