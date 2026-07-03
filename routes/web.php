<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return Inertia::render('home');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('history_reports', function () {
        return Inertia::render('dashboard/report/history');
    })->name('history.reports');

    Route::get('verifikasi_reports', function () {
        return Inertia::render('dashboard/report/verifikasi');
    })->name('verifikasi.report');

    Route::get('proccess_reports', function () {
        return Inertia::render('dashboard/report/proccess');
    })->name('proccess.report');

    Route::get('gagal_reports', function () {
        return Inertia::render('dashboard/report/gagal');
    })->name('gagal.report');

    Route::get('selesai_reports', function () {
        return Inertia::render('dashboard/report/selesai');
    })->name('selesai.report');

    // User Management Routes (existing)
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('users/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::get('users/delete', [UserController::class, 'delete'])->name('users.delete');
    
    // API Routes for AllUser page
    Route::get('user/all', [UserController::class, 'apiIndex']);
    Route::delete('user/{id}', [UserController::class, 'apiDestroy']);

    // AllUser page
    Route::get('all-users', function () {
        return Inertia::render('dashboard/user/AllUser');
    })->name('all.users');
});

require __DIR__.'/reports.php';
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';