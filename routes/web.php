<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('images.index');
});

use App\Http\Controllers\ImageController;

Route::get('/images', [ImageController::class, 'index'])->name('images.index');
Route::get('/images/create', [ImageController::class, 'create'])->name('images.create');
Route::post('/images', [ImageController::class, 'store'])->name('images.store');
Route::get('/images/{id}', [ImageController::class, 'show'])->name('images.show');
Route::get('/images/{id}/edit', [ImageController::class, 'edit'])->name('images.edit');
Route::put('/images/{id}', [ImageController::class, 'update'])->name('images.update');
Route::delete('/images/{id}', [ImageController::class, 'destroy'])->name('images.destroy');
