<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TaxCalculatorController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PortalPublikController;
use App\Http\Controllers\TrackingAdminController;
use App\Http\Controllers\GisController;

/*
|--------------------------------------------------------------------------
| Rute Portal Publik (Tanpa Autentikasi) — Tracking Berdasarkan Kode
|--------------------------------------------------------------------------
*/
Route::prefix('layanan')->name('portal.')->group(function () {
    Route::get('/lacak',          [PortalPublikController::class, 'index'])->name('tracking');
    Route::post('/lacak',         [PortalPublikController::class, 'track'])->name('track');
    Route::get('/lacak/hasil/{kode_tracking}', [PortalPublikController::class, 'showResult'])->name('track.result');
    Route::post('/unggah-berkas', [PortalPublikController::class, 'uploadBerkas'])->name('upload');
});

/*
|--------------------------------------------------------------------------
| Rute Autentikasi (Publik)
|--------------------------------------------------------------------------
*/
Route::get('/',             [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',       [AuthController::class, 'login'])->name('login.process');
Route::post('/logout',      [AuthController::class, 'logout'])->name('logout');
Route::post('/lupa-sandi',  [AuthController::class, 'forgotPassword'])->name('password.request');

/*
|--------------------------------------------------------------------------
| Rute Aplikasi (Dilindungi Middleware Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master Klien
    Route::get('/klien',             [ClientController::class, 'index'])->name('clients.index');
    Route::post('/klien',            [ClientController::class, 'store'])->name('clients.store');
    Route::put('/klien/{client}',    [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/klien/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    // Kalkulator Pajak (Forward Chaining)
    Route::get('/kalkulator',         [TaxCalculatorController::class, 'index'])->name('calculator.index');
    Route::post('/kalkulator/hitung', [TaxCalculatorController::class, 'calculate'])->name('calculator.calculate');

    // Manajemen Kuitansi & Dokumen
    Route::get('/dokumen',                               [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/dokumen/serah-terima',                 [DocumentController::class, 'createSerahTerima'])->name('documents.serah-terima');
    Route::get('/dokumen/{document}/cetak-kuitansi',     [DocumentController::class, 'printKuitansi'])->name('documents.print-kuitansi');
    Route::get('/dokumen/{document}/cetak-serah-terima', [DocumentController::class, 'printSerahTerima'])->name('documents.print-serah-terima');
    Route::delete('/dokumen/{document}',                 [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Manajemen Tracking Dokumen (Admin)
    Route::get('/tracking',                             [TrackingAdminController::class, 'index'])->name('trackings.index');
    Route::get('/tracking/{tax}',                       [TrackingAdminController::class, 'show'])->name('trackings.show');
    Route::post('/tracking/{tax}/update-status',        [TrackingAdminController::class, 'updateStatus'])->name('trackings.update-status');
    Route::delete('/tracking/entry/{tracking}',         [TrackingAdminController::class, 'destroyEntry'])->name('trackings.destroy-entry');

    // ─── GIS (Sistem Informasi Geografis) ──────────────────────────────
    Route::get('/gis',                              [GisController::class, 'index'])->name('gis.index');
    Route::get('/gis/data',                         [GisController::class, 'getData'])->name('gis.data');
    Route::post('/gis/{tax}/koordinat',             [GisController::class, 'updateCoordinates'])->name('gis.update-koordinat');
    Route::post('/gis/{tax}/status-berkas',         [GisController::class, 'updateStatusBerkas'])->name('gis.update-status-berkas');

});
