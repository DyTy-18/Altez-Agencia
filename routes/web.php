<?php

use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
Route::get('/servicios/{slug}', [ServicioController::class, 'show'])->name('servicio');

// Sale de config/altez.php: un servicio nuevo entra solo al sitemap.
Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap', ['servicios' => collect(config('altez.areas'))->pluck('servicios')->flatten(1)])
    ->header('Content-Type', 'application/xml; charset=utf-8'));
