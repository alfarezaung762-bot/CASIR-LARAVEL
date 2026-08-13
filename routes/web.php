<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\loginadmin;
use App\Http\Controllers\UserAdmin\AuthController;
use App\Http\Controllers\UserAdmin\PosController;
use App\Http\Controllers\UserAdmin\MenuController;
use App\Http\Controllers\UserAdmin\PegawaiController;
use App\Http\Controllers\UserAdmin\HistoryController;
use App\Http\Controllers\UserAdmin\SettingController;
use App\Http\Controllers\UserAdmin\CloudinaryController;

// Landing & General Pages
Route::view('/', 'welcome')->name('landing');
Route::view('/dashboard', 'Dashboard.index')->name('dashboard');
Route::view('/tentang', 'Dashboard.tentang')->name('tentang');

// Super Admin Auth & Dashboard Routes (Pengelola Utama)
Route::get('/login', [loginadmin::class, 'showLoginForm'])->name('login');
Route::post('/login', [loginadmin::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [loginadmin::class, 'logout'])->name('admin.logout');

// Super Admin Protected Routes (requires admin login)
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [loginadmin::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/settings', [loginadmin::class, 'settings'])->name('admin.settings');
    Route::post('/admin/settings/profile', [loginadmin::class, 'updateActiveProfile'])->name('admin.settings.profile');
    Route::post('/admin/settings/admins', [loginadmin::class, 'storeAdmin'])->name('admin.settings.admins.store');
    Route::put('/admin/settings/admins/{id}', [loginadmin::class, 'updateAdmin'])->name('admin.settings.admins.update');
    Route::delete('/admin/settings/admins/{id}', [loginadmin::class, 'destroyAdmin'])->name('admin.settings.admins.destroy');
});

// User Admin & Employee Auth Routes (public - no auth required)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/login/employee', [AuthController::class, 'loginEmployee'])->name('login.employee.submit');
Route::post('/user/logout', [AuthController::class, 'logout'])->name('user.logout');

// User Admin & Kasir POS Routes (requires web or employee login)
Route::middleware('auth:web,employee')->prefix('user')->group(function () {
    // POS Kasir (Semua Role)
    Route::get('/pos', [PosController::class, 'index'])->name('user.pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('user.pos.checkout');

    // Riwayat Transaksi (Semua Role)
    Route::get('/history', [HistoryController::class, 'index'])->name('user.history.index');
    Route::post('/history/{id}/soft-delete', [HistoryController::class, 'softDelete'])->name('user.history.softDelete');

    // Menu & Category Management (Admin Toko Only)
    Route::get('/menu', [MenuController::class, 'index'])->name('user.menu.index');
    Route::post('/menu', [MenuController::class, 'store'])->name('user.menu.store');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('user.menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('user.menu.destroy');
    Route::post('/menu/{id}/toggle', [MenuController::class, 'toggleActive'])->name('user.menu.toggle');
    Route::post('/menu/{id}/refresh', [MenuController::class, 'manualRefreshStock'])->name('user.menu.refresh');
    Route::post('/menu/category', [MenuController::class, 'storeCategory'])->name('user.menu.category.store');
    Route::delete('/menu/category/{id}', [MenuController::class, 'destroyCategory'])->name('user.menu.category.destroy');

    // Cloudinary Upload (Admin Toko Only)
    Route::post('/cloudinary/upload', [CloudinaryController::class, 'upload'])->name('user.cloudinary.upload');
    Route::post('/cloudinary/destroy', [CloudinaryController::class, 'destroy'])->name('user.cloudinary.destroy');

    // Pegawai Management (Admin Toko Only)
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('user.pegawai.index');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('user.pegawai.store');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('user.pegawai.update');
    Route::post('/pegawai/{id}/toggle', [PegawaiController::class, 'toggleActive'])->name('user.pegawai.toggle');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('user.pegawai.destroy');

    // Settings (Admin Toko Only)
    Route::get('/settings', [SettingController::class, 'index'])->name('user.settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('user.settings.update');
});

Route::get('/cek-db', function () {
    try {
        DB::connection()->getPdo();
        return "Koneksi database sukses! Terhubung ke database: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "Koneksi database gagal! Error: " . $e->getMessage();
    }
});