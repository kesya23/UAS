<?php
use App\Http\Controllers\{AppController as App, CrudController as Crud, KlaimController as Klaim};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [App::class, 'login'])->middleware('throttle:5,1');
});
Route::get('/', fn () => redirect()->route(auth()->check() ? auth()->user()->role.'.dashboard' : 'login'));

Route::middleware('auth')->group(function () {
    foreach (['mahasiswa', 'petugas', 'admin'] as $role)
        Route::get("/$role/dashboard", [App::class, 'dashboard'])->middleware("role:$role")->name("$role.dashboard");

    Route::post('/logout', [App::class, 'logout'])->name('logout');
    Route::get('/riwayat', [App::class, 'riwayat'])->name('riwayat');
    Route::view('/profil', 'profil')->name('profil');
    Route::put('/profil', [App::class, 'profil']);
    Route::view('/password', 'password')->name('password');
    Route::put('/password', [App::class, 'password']);

    Route::get('/klaim', [Klaim::class, 'index'])->name('klaim.index');
    Route::post('/klaim', [Klaim::class, 'store'])->middleware('role:mahasiswa,admin')->name('klaim.store');
    Route::middleware('role:admin')->group(function () {
        Route::put('/klaim/{klaim}', [Klaim::class, 'update'])->name('klaim.update');
        Route::delete('/klaim/{klaim}', [Klaim::class, 'destroy'])->name('klaim.destroy');
    });
    Route::patch('/klaim/{klaim}/verifikasi', [Klaim::class, 'verifikasi'])->middleware('role:petugas,admin')->name('klaim.verifikasi');

    Route::middleware('role:petugas,admin')->group(function () {
        Route::get('/serah-terima', [Klaim::class, 'serah'])->name('serah');
        Route::get('/pencocokan', [App::class, 'cocok'])->name('cocok');
        Route::get('/laporan', [App::class, 'laporan'])->name('laporan');
    });
    Route::post('/serah-terima/{klaim}', [Klaim::class, 'serahStore'])->middleware('role:petugas')->name('serah.store');

    Route::prefix('data/{r}')->group(function () {
        Route::get('/', [Crud::class, 'index'])->name('data.index');
        Route::get('/tambah', [Crud::class, 'form'])->name('data.create');
        Route::post('/', [Crud::class, 'save'])->name('data.store');
        Route::get('/{id}/edit', [Crud::class, 'form'])->whereNumber('id')->name('data.edit');
        Route::put('/{id}', [Crud::class, 'save'])->whereNumber('id')->name('data.update');
        Route::delete('/{id}', [Crud::class, 'destroy'])->whereNumber('id')->name('data.destroy');
        Route::patch('/{id}/status', [Crud::class, 'status'])->whereNumber('id')->name('data.status');
    });
});
