<?php

use App\Http\Controllers\HaloController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TiketController::class, 'index'])->name('tiket.index');
Route::get('/{id}/edit', [TiketController::class, 'edit'])->name('tiket.edit');

Route::post('/', [TiketController::class, 'store'])->name('tiket.store');
Route::put('/{id}', [TiketController::class, 'update'])->name('tiket.update');

Route::delete('/{id}/delete', [TiketController::class, 'destroy'])->name('tiket.delete');
