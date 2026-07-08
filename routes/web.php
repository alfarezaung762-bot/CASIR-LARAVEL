<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::view('/', 'welcome')->name('landing');
Route::view('/dashboard', 'Dashboard.index')->name('dashboard');
Route::view('/login', 'Dashboard.admin.login')->name('login');
Route::view('/tentang', 'Dashboard.tentang')->name('tentang');
Route::view('/admin/settings', 'Dashboard.admin.settings')->name('admin.settings');

Route::get('/cek-db', function () {
    try {
        DB::connection()->getPdo();
        return "Koneksi database sukses! Terhubung ke database: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "Koneksi database gagal! Error: " . $e->getMessage();
    }
});