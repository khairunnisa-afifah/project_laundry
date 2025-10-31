<?php

use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard sesuai role
Route::get('/admin/dashboard', fn() => view('dashboard.admin'))
    ->name('admin.dashboard')
    ->middleware(['auth','role:admin']);

Route::get('/kasir/dashboard', fn() => view('dashboard.kasir'))
    ->name('kasir.dashboard')
    ->middleware(['auth','role:kasir']);

Route::get('/owner/dashboard', fn() => view('dashboard.owner'))
    ->name('owner.dashboard')
    ->middleware(['auth','role:owner']);

Route::resource('members', MemberController::class)
    ->middleware(['auth','role:admin,kasir']);

Route::resource('outlets', OutletController::class)
    ->middleware(['auth','role:admin']);

Route::resource('pakets', PaketController::class)
    ->middleware(['auth', 'role:admin']);

Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('users', UserController::class);});

Route::resource('transaksis', TransaksiController::class)
    ->middleware(['auth','role:admin,kasir']);

Route::get('/transaksis/{id}/cetak', [TransaksiController::class, 'cetak'])->name('transaksis.cetak');

// Laporan
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak');

Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');





