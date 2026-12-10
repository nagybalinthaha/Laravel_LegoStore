<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LegoController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/legos', [LegoController::class, 'index'])->name('legos.index');