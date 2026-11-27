<?php

use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\DashboardMahasantriController;
use App\Http\Controllers\DashboardPendaftaranController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('index');
});
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout']);




Route::get('/daftar', [PendaftaranController::class, 'index']);
Route::post('/daftar', [PendaftaranController::class, 'store']);


Route::group(['middleware' => ['role:admin']], function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('/dashboard/pendaftar', DashboardPendaftaranController::class)->parameter('pendaftar', 'pendaftaran');


    Route::put('/dashboard/pendaftar/{id}/verifikasi', [DashboardPendaftaranController::class, 'verifikasi'])->middleware('auth');


    Route::resource('/dashboard/mahasantri', DashboardMahasantriController::class);
    Route::get('/dashboard/mahasantri/{mahasantri}/detail', [DashboardMahasantriController::class, 'detail']);


    Route::get('/tampilkan-file', [DashboardPendaftaranController::class, 'tampilkanFile'])->name('pendaftar.tampilkanFile');



});
