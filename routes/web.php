<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuktiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])->name('password.change.form');
    Route::post('/ganti-password', [AuthController::class, 'updatePassword'])->name('password.change.update');

    Route::middleware('check.password')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/tagihan-saya', [TagihanController::class, 'saya'])->name('tagihan.saya');
        Route::get('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'formUpload'])->name('pembayaran.upload.form');
        Route::post('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.upload.store');

        Route::get('/tagihan/{tagihan}', [TagihanController::class, 'show'])->name('tagihan.show');
        Route::get('/pembayaran/{pembayaran}/kuitansi', [PembayaranController::class, 'kuitansi'])->name('pembayaran.kuitansi');

        Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
        Route::get('/laporan/tahunan', [LaporanController::class, 'tahunan'])->name('laporan.tahunan');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/tahunan/export-pdf', [LaporanController::class, 'exportPdfTahunan'])->name('laporan.tahunan.export.pdf');

        Route::middleware('role:bendahara,ketua')->group(function () {
            Route::get('/foto-bukti', [BuktiController::class, 'show'])->name('bukti.show');
            Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
            Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
            Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
            Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
            Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
            Route::get('/audit-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
        });

        Route::middleware('role:bendahara')->group(function () {
            Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
            Route::get('/warga/tambah', [WargaController::class, 'create'])->name('warga.create');
            Route::post('/warga', [WargaController::class, 'store'])->name('warga.store');
            Route::get('/warga/{warga}/edit', [WargaController::class, 'edit'])->name('warga.edit');
            Route::put('/warga/{warga}', [WargaController::class, 'update'])->name('warga.update');
            Route::post('/warga/{warga}/toggle-status', [WargaController::class, 'toggleStatus'])->name('warga.toggle-status');
            Route::post('/warga/{warga}/buat-akun', [WargaController::class, 'buatAkun'])->name('warga.buat-akun');
            Route::post('/warga/{warga}/reset-password', [WargaController::class, 'resetPassword'])->name('warga.reset-password');

            Route::post('/tagihan/generate', [TagihanController::class, 'generateManual'])->name('tagihan.generate');
            Route::post('/tagihan/{tagihan}/keringanan', [TagihanController::class, 'keringanan'])->name('tagihan.keringanan');

            Route::get('/pembayaran/antrean', [PembayaranController::class, 'antrean'])->name('pembayaran.antrean');
            Route::get('/pembayaran/catat-langsung', [PembayaranController::class, 'createLangsung'])->name('pembayaran.catat-langsung');
            Route::post('/pembayaran/catat-langsung', [PembayaranController::class, 'storeLangsung'])->name('pembayaran.store-langsung');
            Route::post('/pembayaran/{pembayaran}/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
            Route::post('/pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');

            Route::get('/pengeluaran/ajukan', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
            Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');

            Route::get('/donasi/catat', [DonasiController::class, 'create'])->name('donasi.create');
            Route::post('/donasi', [DonasiController::class, 'store'])->name('donasi.store');
        });

        Route::middleware('role:ketua')->group(function () {
            Route::post('/pengeluaran/{pengeluaran}/setujui', [PengeluaranController::class, 'setujui'])->name('pengeluaran.setujui');
            Route::post('/pengeluaran/{pengeluaran}/tolak', [PengeluaranController::class, 'tolak'])->name('pengeluaran.tolak');
        });
    });
});
