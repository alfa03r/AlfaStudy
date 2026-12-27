<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/kata_sambutan', function () {
    return 'Selamat Datang Para Tamu Hadirin Sekalian, Semoga Acara Ini Dapat Memberikan Manfaat Bagi Kita Semua';
});

Route::get('/salam_dari_binjai', function () {
    echo "Ini Adalah Halaman baru <br>";
    return "Hello Binjai";
});

Route::get('/', [DashboardController::class, 'index']);
                                                                                                                                                
Route::get('/biodata', [UserController::class, 'index']);

Route::post('/submit', [UserController::class, 'store']);

Route::get('/table', function () {
    return view('pages.table');
});

Route::get('/data-table', function () {
    return view('pages.data-table');
});