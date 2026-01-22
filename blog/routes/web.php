<?php

use App\Http\Controllers\ArticuloController;
use Illuminate\Support\Facades\Route;

//Route::view('/', 'welcome');

Route::view('/','welcome');

Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos.index');
Route::get("/articulos/create", [ArticuloController::class, 'create'])->name('articulos.create');
Route::post("/articulos", [ArticuloController::class, 'store'])->name('articulos.store');
Route::get("/articulos/{id}", [ArticuloController::class, 'show'])->name('articulos.show');
Route::get("/articulos/{id}/edit", [ArticuloController::class, 'edit'])->name('articulos.edit');
Route::put("/articulos/{id}", [ArticuloController::class, 'update'])->name('articulos.update');
Route::delete("/articulos/{id}", [ArticuloController::class, 'destroy'])->name('articulos.destroy');

Route::resource("/articulos", ArticuloController::class);
