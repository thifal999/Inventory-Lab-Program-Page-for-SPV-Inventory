<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaboratoryController;

// Route Tampilan Login
Route::get('/', [AuthController::class, 'index'])->name('login');

// Proses Autentikasi Login
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

// Route Dashboard SPV
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/users', [UserController::class, 'index'])->name('users.index');
Route::post('/dashboard/users', [UserController::class, 'store'])->name('users.store');
Route::put('/dashboard/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/dashboard/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
Route::post('/dashboard/users/bulk-delete', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
Route::get('/dashboard/users/export/pdf', [UserController::class, 'exportPdf'])->name('users.export.pdf');

// Route Update Status Request (Approve/Reject) via Pop Up SPV
Route::post('/request/{id}/update-status', [DashboardController::class, 'updateStatus'])->name('request.updateStatus');

// Route Handle Upload Foto Profil
Route::post('/profile/upload', [DashboardController::class, 'uploadPhoto'])->name('profile.upload');

// Proses Logout (persiapan ke depan)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// =============================================
// LABORATORY ROUTES
// =============================================
Route::get('/dashboard/laboratory', [LaboratoryController::class, 'index'])->name('laboratory.index');
Route::post('/dashboard/laboratory', [LaboratoryController::class, 'store'])->name('laboratory.store');
Route::put('/dashboard/laboratory/{lab_id}', [LaboratoryController::class, 'update'])->name('laboratory.update');
Route::delete('/dashboard/laboratory/{lab_id}', [LaboratoryController::class, 'destroy'])->name('laboratory.destroy');
Route::get('/dashboard/laboratory/export/pdf', [LaboratoryController::class, 'exportPdf'])->name('laboratory.export.pdf');
