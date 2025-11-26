<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('buku', [BukuController::class, 'index'])->name('buku');
Route::post('buku', [BukuController::class, 'store']);
Route::get('buku/{id}', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('buku/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('buku/{id}', [BukuController::class, 'destroy'])->name('buku.delete');
