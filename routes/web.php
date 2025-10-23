<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [CustomerController::class, 'menu'])->name('menu');
Route::get('/search', [CustomerController::class, 'searchPage'])->name('search.page');
Route::post('/search', [CustomerController::class, 'search'])->name('search');
Route::get('/add-customer', [CustomerController::class, 'addPage'])->name('add.page');
Route::post('/add-customer', [CustomerController::class, 'store'])->name('add.customer');
