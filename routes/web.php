<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserManagementController;


Route::get('/', function () {
    return view('welcome');
});


// ─── PROTECTED ROUTES (harus login) ─────────────────────────
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {

    // ── Dashboard (semua role) ─────────────────────────
    Route::get('/dashboard', function () {

        $user = Auth::user();

        // admin langsung ke manajemen user
        if ($user->isAdmin()) {
            return redirect()->route('admin.users');
        }

        return view('dashboard');

    })->name('dashboard');


    // ── Menu berdasarkan role ─────────────────────────
    Route::get('/triage', function () {
        return view('triage');
    })->middleware('role:dokter,perawat,admin')
      ->name('triage');


    Route::get('/registrasi', function () {
        return view('registrasi');
    })->middleware('role:perawat,pmik,admin')
      ->name('registrasi');


    Route::get('/rekam-medis', function () {
        return view('rekam_medis');
    })->middleware('role:pmik,dokter,admin')
      ->name('rekam.medis');


    Route::get('/monitoring', function () {
        return view('monitoring');
    })->middleware('role:dokter,perawat,pmik,admin')
      ->name('monitoring');


    // ── Admin Routes ─────────────────────────
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            // manajemen user
            Route::get('/users', [UserManagementController::class, 'index'])
                ->name('users');

            Route::post('/users', [UserManagementController::class, 'store'])
                ->name('users.store');

            // fitur lama
            Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])
                ->name('update-role');

            Route::delete('/users/{user}', [AdminController::class, 'destroy'])
                ->name('delete-user');

        });

});