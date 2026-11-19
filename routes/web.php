<?php

use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kasir');
Route::redirect('/login', '/admin/login')->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
});