<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\KeuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::post('/forgot-password', function (\Illuminate\Http\Request $req) {
    $req->validate(['nim' => 'required'], ['nim.required' => 'NIM wajib diisi.']);
    return back()->with('status', 'Permintaan diterima. Hubungi bendahara HMIT dengan menyebutkan NIM kamu.');
})->name('password.request.submit');

Route::get('/register-info', fn() => view('auth.register-info'))->name('register.info');

// Protected
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Anggota
    Route::get('/anggota',              [AnggotaController::class, 'index'])->name('anggota.index');
    Route::post('/anggota',             [AnggotaController::class, 'store'])->name('anggota.store');
    Route::put('/anggota/{anggota}',    [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

    // Pembayaran Kas
    Route::get('/pembayaran',           [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/lunas',    [PembayaranController::class, 'tandaiLunas'])->name('pembayaran.lunas');
    Route::post('/pembayaran/batalkan', [PembayaranController::class, 'batalkan'])->name('pembayaran.batalkan');

    // Riwayat & Tagihan
    Route::get('/riwayat',  [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
    Route::get('/tagihan',  [PembayaranController::class, 'tagihan'])->name('pembayaran.tagihan');

    // Laporan Keuangan
    Route::get('/keuangan',             [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/keuangan',            [KeuanganController::class, 'store'])->name('keuangan.store');
    Route::delete('/keuangan/{keuangan}',[KeuanganController::class, 'destroy'])->name('keuangan.destroy');
});
