<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\LabRequestController;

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

// =============================================
// LAB REQUEST ROUTES
// =============================================
Route::get('/dashboard/lab-request', [LabRequestController::class, 'index'])
    ->name('lab-request.index');

// Update status SATU item: pakai requestId + asetId sebagai parameter
Route::post('/dashboard/lab-request/{requestId}/item/{asetId}/status',
    [LabRequestController::class, 'updateItemStatus'])
    ->name('lab-request.item.status');

// Bulk update (Approve All / Reject All): pakai requestId
Route::post('/dashboard/lab-request/{requestId}/bulk',
    [LabRequestController::class, 'bulkUpdateStatus'])
    ->name('lab-request.bulk.status');

Route::get('/dashboard/lab-request/export/pdf',
    [LabRequestController::class, 'exportPdf'])
    ->name('lab-request.export.pdf');
