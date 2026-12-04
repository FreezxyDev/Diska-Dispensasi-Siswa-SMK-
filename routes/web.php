<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\GuruAuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\IzinController;


Route::get('/', fn() => view('lp.brnd'))->name('beranda');
Route::get('/fitur', fn() => view('lp.fitur'))->name('fitur');
Route::get('/panduan', fn() => view('lp.panduan'))->name('panduan');
Route::get('/kontak', fn() => view('lp.kontak'))->name('kontak');

Route::get('/Instal', fn() => view('Instal'))->name('Instal');

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::get('/login',        [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/logout',      [AdminController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel (protected)
|--------------------------------------------------------------------------
*/
Route::middleware('auth.admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'));
    Route::get('/izin',      fn() => view('admin.izin'));
    Route::get('/pengaturan',fn() => view('admin.pengaturan'));

    // Kelola Admin
    Route::get('/admin-list',              [AdminController::class, 'index']);
    Route::post('/admin-list',             [AdminController::class, 'store']);
    Route::get('/admin-list/edit/{id}',    [AdminController::class, 'edit']);
    Route::post('/admin-list/update/{id}', [AdminController::class, 'update']);
    Route::get('/admin-list/delete/{id}',  [AdminController::class, 'destroy']);

    // Kelola Guru
    Route::get('/guru',               [GuruController::class, 'index']);
    Route::post('/guru',              [GuruController::class, 'store']);
    Route::get('/guru/edit/{id}',     [GuruController::class, 'edit']);
    Route::post('/guru/update/{id}',  [GuruController::class, 'update']);
    Route::get('/guru/delete/{id}',   [GuruController::class, 'destroy']);
    Route::post('/guru/import',       [GuruController::class, 'import'])->name('import.guru');
    Route::get('/guru/export',        [GuruController::class, 'export'])->name('export.guru');

    // Kelola Siswa
    Route::get('/siswa',              [SiswaController::class, 'index']);
    Route::post('/siswa',             [SiswaController::class, 'store']);
    Route::get('/siswa/edit/{id}',    [SiswaController::class, 'edit']);
    Route::post('/siswa/update/{id}', [SiswaController::class, 'update']);
    Route::get('/siswa/delete/{id}',  [SiswaController::class, 'destroy']);
    Route::post('/siswa/import',      [SiswaController::class, 'import'])->name('import.siswa');
    Route::get('/siswa/export',       [SiswaController::class, 'export'])->name('export.siswa');
});

/*
|--------------------------------------------------------------------------
| Siswa
|--------------------------------------------------------------------------
*/
Route::get('/login-siswa',   [SiswaAuthController::class, 'showLogin'])->name('login.siswa');
Route::post('/login-siswa',  [SiswaAuthController::class, 'login']);
Route::post('/logout-siswa', [SiswaAuthController::class, 'logout'])->name('logout.siswa');

Route::middleware('auth.siswa')->group(function () {
    Route::get('/siswa/home',        fn() => view('siswa.home'));
    Route::get('/siswa/izin',        [IzinController::class, 'indexSiswa']);
    Route::get('/siswa/izin/create', [IzinController::class, 'create']);
    Route::post('/siswa/izin/store', [IzinController::class, 'store']);

    Route::post('/siswa/izin/{id}/upload-surat', [IzinController::class, 'uploadSuratPendukung'])
        ->name('siswa.izin.upload-surat');

    Route::get('/siswa/izin/{id}/pdf', [IzinController::class, 'exportPdf'])
        ->name('siswa.izin.pdf');
});

/*
|--------------------------------------------------------------------------
| Guru
|--------------------------------------------------------------------------
*/
Route::get('/login-guru',   [GuruAuthController::class, 'showLogin'])->name('login.guru');
Route::post('/login-guru',  [GuruAuthController::class, 'login']);
Route::post('/logout-guru', [GuruAuthController::class, 'logout'])->name('logout.guru');

Route::middleware('auth.guru')->group(function () {
    Route::get('/guru/home', fn() => view('guru.home'));
    Route::get('/guru/izin', [IzinController::class, 'indexGuru']);

    Route::post('/izin/{id}/acc-wali',   [IzinController::class, 'accWali']);
    Route::post('/izin/{id}/tolak-wali', [IzinController::class, 'tolakWali']);

    Route::post('/izin/{id}/acc-kesiswaan',   [IzinController::class, 'accKesiswaan']);
    Route::post('/izin/{id}/tolak-kesiswaan', [IzinController::class, 'tolakKesiswaan']);

    Route::get('/guru/izin/{id}/pdf', [IzinController::class, 'exportPdf'])
        ->name('guru.izin.pdf');
});

Route::get('/export-izin', [IzinController::class, 'izinexport'])->name('export.izin');
Route::get('/offline.html', fn() => response()->file(public_path('offline.html')));