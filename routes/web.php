<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
Route::get('/detalles', function () {
    return view('detalles');
})->name('detalles');
Route::get('/carrito', function () {
    return view('carrito');
})->name('carrito');
