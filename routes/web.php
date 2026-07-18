<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\loginadmin;

Route::view('/', 'welcome')->name('landing');
Route::view('/dashboard', 'Dashboard.index')->name('dashboard');
Route::view('/tentang', 'Dashboard.tentang')->name('tentang');

// Admin Auth Routes
Route::get('/login', [loginadmin::class, 'showLoginForm'])->name('login');
Route::post('/login', [loginadmin::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [loginadmin::class, 'logout'])->name('admin.logout');

// Protected Admin Routes
Route::get('/admin/dashboard', [loginadmin::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/settings', [loginadmin::class, 'settings'])->name('admin.settings');
Route::post('/admin/settings/profile', [loginadmin::class, 'updateActiveProfile'])->name('admin.settings.profile');
Route::post('/admin/settings/admins', [loginadmin::class, 'storeAdmin'])->name('admin.settings.admins.store');
Route::put('/admin/settings/admins/{id}', [loginadmin::class, 'updateAdmin'])->name('admin.settings.admins.update');
Route::delete('/admin/settings/admins/{id}', [loginadmin::class, 'destroyAdmin'])->name('admin.settings.admins.destroy');

Route::get('/cek-db', function () {
    try {
        DB::connection()->getPdo();
        return "Koneksi database sukses! Terhubung ke database: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "Koneksi database gagal! Error: " . $e->getMessage();
    }
});