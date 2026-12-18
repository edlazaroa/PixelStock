<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleatController;
use App\Http\Controllers\ProducteController;
use App\Http\Controllers\OficinaController;
use App\Http\Controllers\CategoriaController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');
    Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])
        ->name('empleats.departament');
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])
        ->name('productes.plataforma');
    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
    Route::get('/oficines', [OficinaController::class, 'index'])->name('oficines.index');
});
