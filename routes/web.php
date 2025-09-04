<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home') ->middleware('web');
Route::get('/home/fotohome/{id}', [App\Http\Controllers\HomeController::class, 'fotohome'])->name('fotohome');
Route::resource('likefoto',App\Http\Controllers\LikeFotoController::class);
Route::resource('album', App\Http\Controllers\AlbumController::class);
Route::resource('foto', App\Http\Controllers\FotoController::class);
