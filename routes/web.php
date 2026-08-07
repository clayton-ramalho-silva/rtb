<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [\App\Http\Controllers\PageController::class, 'home'])->name('home');

Route::get('/contato', [\App\Http\Controllers\PageController::class, 'contato'])->name('contato');
Route::get('/servicos', [\App\Http\Controllers\PageController::class, 'servicos'])->name('services');
Route::get('/sobre', [\App\Http\Controllers\PageController::class, 'sobre'])->name('sobre');

// Route::post('/contato', [\App\Http\Controllers\ContatoController::class, 'store'])->name('contato.store');
Route::post('/contato', [ContactController::class, 'store'])->name('contato.store');

