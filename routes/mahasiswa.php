<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\PenggunaanBeasiswaController;
use App\Http\Controllers\Mahasiswa\BiodataController;

Route::middleware([
    'auth',
    'role:mahasiswa'
])
->prefix('mahasiswa')
->name('mahasiswa.')
->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class,'index']
    )->name('dashboard');

    Route::get(
        '/biodata',
        [BiodataController::class, 'index']
    )->name('biodata.index');

    Route::post(
        '/biodata',
        [BiodataController::class, 'update']
    )->name('biodata.update');

    Route::resource(
        'penggunaan-beasiswa',
        PenggunaanBeasiswaController::class
    );

});