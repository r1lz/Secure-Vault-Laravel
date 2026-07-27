<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VaultFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('vault.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/vault', [VaultFileController::class, 'index'])->name('vault.index');
    Route::post('/vault', [VaultFileController::class, 'store'])
        ->middleware('throttle:vault-upload')
        ->name('vault.store');
    Route::delete('/vault/{vaultFile}', [VaultFileController::class, 'destroy'])->name('vault.destroy');
    Route::get('/vault/{vaultFile}/link', [VaultFileController::class, 'generateLink'])->name('vault.link');
    Route::get('/vault/{vaultFile}/logs', [VaultFileController::class, 'logs'])->name('vault.logs');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'check-admin'])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::put('/admin/global-limit', [\App\Http\Controllers\AdminController::class, 'updateGlobalUploadLimit'])->name('admin.update_global_limit');
    Route::put('/admin/global-server-storage', [\App\Http\Controllers\AdminController::class, 'updateGlobalServerStorage'])->name('admin.update_global_server_storage');
    Route::put('/admin/users/{user}/storage-limit', [\App\Http\Controllers\AdminController::class, 'updateStorageLimit'])->name('admin.update_storage_limit');
    Route::delete('/admin/files/{file}', [\App\Http\Controllers\AdminController::class, 'deleteFile'])->name('admin.delete_file');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.delete_user');
    // Log management
    Route::get('/admin/users/{user}/logs', [\App\Http\Controllers\AdminController::class, 'userLogs'])->name('admin.user_logs');
    Route::delete('/admin/logs', [\App\Http\Controllers\AdminController::class, 'clearAllLogs'])->name('admin.logs.clear_all');
    Route::delete('/admin/users/{user}/logs', [\App\Http\Controllers\AdminController::class, 'clearUserLogs'])->name('admin.logs.clear_user');
    Route::delete('/admin/logs/{log}', [\App\Http\Controllers\AdminController::class, 'clearSingleLog'])->name('admin.logs.clear_single');
});

Route::get('/vault/{vaultFile}/download', [VaultFileController::class, 'download'])
    ->middleware(['auth', 'signed', 'throttle:vault-download'])
    ->name('vault.download');

require __DIR__.'/auth.php';
