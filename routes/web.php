<?php

use App\Http\Controllers\BasketController;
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

Route::get('/', [BasketController::class, 'index']);
Route::post('/basket/add', [BasketController::class, 'add'])->name('basket.add');
Route::post('/basket/delete', [BasketController::class, 'delete'])->name('basket.delete');
Route::post('/basket/clear', [BasketController::class, 'clear'])->name('basket.clear');
Route::post('/basket/update', [BasketController::class, 'update'])->name('basket.update');
