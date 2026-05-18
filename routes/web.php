<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\AdminController;

Route::get('/cek-waktu', function () {
    return \Carbon\Carbon::now()->toDateTimeString();
});

// ROUTE - PUBLIK
Route::get('/', [AntrianController::class, 'index'])->name('publik.index');
Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');
Route::match(['get', 'post'], '/antrian/track', [AntrianController::class, 'track'])->name('antrian.track');
Route::get('/monitor', [AntrianController::class, 'monitor'])->name('publik.monitor');
Route::get('/monitor/data', [AntrianController::class, 'getMonitorData'])->name('antrian.monitor.data');

// ROUTE - PETUGAS
Route::middleware('petugas')->prefix('loket')->name('loket.')->group(function () {
    Route::get('/', [LoketController::class, 'index'])->name('index');
    Route::get('/data', [LoketController::class, 'getData'])->name('data');
    // Status Loket
    Route::patch('/toggle-status', [LoketController::class, 'toggleStatus'])->name('toggle');

    // Operasional Antrian
    Route::patch('/{antrian}/call', [LoketController::class, 'call'])->name('call');
    Route::patch('/{antrian}/service', [LoketController::class, 'service'])->name('service');
    Route::patch('/{antrian}/finish', [LoketController::class, 'finish'])->name('finish');
    Route::patch('/{antrian}/skip', [LoketController::class, 'skip'])->name('skip');
    Route::patch('/{antrian}/canceled', [LoketController::class, 'canceled'])->name('canceled');
    Route::delete('/{antrian}', [LoketController::class, 'destroy'])->name('destroy');
});

// ROUTE - PETUGAS (Khusus Petugas yang Belum Terhubung ke Loket Manapun)
Route::middleware('auth')->get('/petugas/belum-ditugaskan', function () {
    // Pastikan Hanya Petugas yang Belum Terhubung ke Loket Manapun yang Bisa Akses
    if (Auth::user()->role !== 'petugas' || !is_null(Auth::user()->id_loket)) {
        return redirect()->route('publik.index');
    }
    return view('petugas.unassigned');
})->name('petugas.unassigned');

// ROUTE - ADMIN
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // CRUD Loket
    Route::get('/loket', [AdminController::class, 'loketIndex'])->name('loket.index');
    Route::get('/loket/create', [AdminController::class, 'loketCreate'])->name('loket.create');
    Route::post('/loket', [AdminController::class, 'loketStore'])->name('loket.store');
    Route::get('/loket/{loket}/edit', [AdminController::class, 'loketEdit'])->name('loket.edit');
    Route::put('/loket/{loket}', [AdminController::class, 'loketUpdate'])->name('loket.update');
    Route::delete('/loket/{loket}', [AdminController::class, 'loketDestroy'])->name('loket.destroy');
    Route::post('/loket/{loket}/assign', [AdminController::class, 'assignPetugas'])->name('loket.assign');
    Route::post('/loket/{loket}/unassign', [AdminController::class, 'unassignPetugas'])->name('loket.unassign');
    
    // CRUD Petugas
    Route::get('/petugas', [AdminController::class, 'petugasIndex'])->name('petugas.index');
    Route::get('/petugas/create', [AdminController::class, 'petugasCreate'])->name('petugas.create');
    Route::post('/petugas', [AdminController::class, 'petugasStore'])->name('petugas.store');
    Route::get('/petugas/{user}/edit', [AdminController::class, 'petugasEdit'])->name('petugas.edit');
    Route::put('/petugas/{user}', [AdminController::class, 'petugasUpdate'])->name('petugas.update');
    Route::delete('/petugas/{user}', [AdminController::class, 'petugasDestroy'])->name('petugas.destroy');
});

require __DIR__.'/auth.php';