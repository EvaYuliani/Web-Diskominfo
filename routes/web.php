<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; 
use App\Http\Controllers\AdminUserController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\ReportController; 
use App\Http\Controllers\LaporanKaryawanController; 

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin,programmer'])->group(function () {
        Route::get('/manage/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/manage/reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('/manage/reports', [ReportController::class, 'store'])->name('reports.store');
        Route::get('/manage/reports/{report}/download', [ReportController::class, 'downloadPdf'])->name('reports.download');
        Route::delete('/manage/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
        Route::get('/manage/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
        Route::put('/manage/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
        Route::patch('/manage/reports/{report}/submit', [ReportController::class, 'submit'])->name('reports.submit');
        Route::patch('/reports/{report}/revision', [ReportController::class, 'requestRevision'])->name('reports.revision');
        Route::patch('/reports/{report}/cancel-revision', [ReportController::class, 'cancelRevision'])->name('reports.cancel_revision');
    });

    Route::middleware(['role:admin,karyawan'])->group(function () {
        Route::get('/manage/laporan-karyawan', [LaporanKaryawanController::class, 'index'])->name('laporan-karyawan.index');
        Route::get('/manage/laporan-karyawan/create', [LaporanKaryawanController::class, 'create'])->name('laporan-karyawan.create');
        Route::post('/manage/laporan-karyawan', [LaporanKaryawanController::class, 'store'])->name('laporan-karyawan.store');
        Route::get('/manage/laporan-karyawan/{laporanKaryawan}/edit', [LaporanKaryawanController::class, 'edit'])->name('laporan-karyawan.edit');
        Route::put('/manage/laporan-karyawan/{laporanKaryawan}', [LaporanKaryawanController::class, 'update'])->name('laporan-karyawan.update');
        Route::delete('/manage/laporan-karyawan/{laporanKaryawan}', [LaporanKaryawanController::class, 'destroy'])->name('laporan-karyawan.destroy');
        Route::patch('/manage/laporan-karyawan/{laporanKaryawan}/submit', [LaporanKaryawanController::class, 'submit'])->name('laporan-karyawan.submit');
        Route::get('/manage/laporan-karyawan/{laporanKaryawan}/pdf', [LaporanKaryawanController::class, 'downloadPdf'])->name('laporan-karyawan.pdf');
        Route::patch('/manage/laporan-karyawan/{laporanKaryawan}/revision', [LaporanKaryawanController::class, 'requestRevision'])->name('laporan-karyawan.revision');
        Route::patch('/manage/laporan-karyawan/{laporanKaryawan}/cancel-revision', [LaporanKaryawanController::class, 'cancelRevision'])->name('laporan-karyawan.cancel_revision');
    });
});

Route::middleware(['auth', 'verified', IsAdmin::class])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');
    Route::patch('/admin/users/{id}/reset', [AdminUserController::class, 'resetPassword'])->name('admin.users.reset');
});

require __DIR__.'/auth.php';