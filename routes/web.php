<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PidatoController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GaleriVideoController;

/*
|--------------------------------------------------------------------------
| ROOT → REDIRECT KE LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Beranda publik
Route::get('/', [HomeController::class, 'publicIndex'])->name('home');

// Dashboard admin/operator
Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');
});


/*
|--------------------------------------------------------------------------
| PROFIL (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::prefix('profil')->group(function () {
    Route::get('/gambaran-umum', [PagesController::class, 'gambaranUmum'])->name('profil.gambaran');
    Route::get('/tugas-fungsi', [PagesController::class, 'tugasFungsi'])->name('profil.tugas');
    Route::get('/visi-misi', [PagesController::class, 'visiMisi'])->name('profil.visi');
    Route::get('/struktur', [PagesController::class, 'struktur'])->name('profil.struktur');
});

/*
|--------------------------------------------------------------------------
| LAYANAN & KONTAK (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/layanan', [PagesController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [PagesController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| BERITA
|--------------------------------------------------------------------------
*/
// PUBLIC
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

// DASHBOARD (ADMIN/OPERATOR)
Route::middleware('auth')->prefix('dashboard/berita')->group(function () {
    Route::get('/', [BeritaController::class, 'dashboardIndex'])->name('dashboard.berita.index');
    Route::get('/create', [BeritaController::class, 'create'])->name('dashboard.berita.create');
    Route::post('/', [BeritaController::class, 'store'])->name('dashboard.berita.store');
    Route::get('/{id}/edit', [BeritaController::class, 'edit'])->name('dashboard.berita.edit');
    Route::put('/{id}', [BeritaController::class, 'update'])->name('dashboard.berita.update');
    Route::delete('/{id}', [BeritaController::class, 'destroy'])->name('dashboard.berita.destroy');
});

/*
|--------------------------------------------------------------------------
| PIDATO
|--------------------------------------------------------------------------
*/
// PUBLIC
Route::get('/pidato', [PidatoController::class, 'index'])->name('pidato.index');

// DASHBOARD (ADMIN/OPERATOR)
Route::middleware('auth')->prefix('dashboard/pidato')->group(function () {
    Route::get('/create', [PidatoController::class, 'create'])->name('dashboard.pidato.create');
    Route::post('/', [PidatoController::class, 'store'])->name('dashboard.pidato.store');
    Route::get('/{pidato}/edit', [PidatoController::class, 'edit'])->name('dashboard.pidato.edit');
    Route::put('/{pidato}', [PidatoController::class, 'update'])->name('dashboard.pidato.update');
    Route::delete('/{pidato}', [PidatoController::class, 'destroy'])->name('dashboard.pidato.destroy');
});

/*
|--------------------------------------------------------------------------
| GALERI
|--------------------------------------------------------------------------
*/
// PUBLIC
Route::get('/galeri/foto', [GaleriController::class, 'index'])->name('galeri.foto.index');
Route::get('/galeri/video', [GaleriVideoController::class, 'index'])->name('galeri.video.index');

// DASHBOARD (ADMIN/OPERATOR)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/galeri', [GaleriController::class, 'dashboard'])->name('dashboard.galeri.index');

    // FOTO
    Route::prefix('dashboard/galeri/foto')->group(function () {
        Route::get('/create', [GaleriController::class, 'create'])->name('dashboard.galeri.foto.create');
        Route::post('/', [GaleriController::class, 'store'])->name('dashboard.galeri.foto.store');
        Route::get('/{id}/edit', [GaleriController::class, 'edit'])->name('dashboard.galeri.foto.edit');
        Route::put('/{id}', [GaleriController::class, 'update'])->name('dashboard.galeri.foto.update');
        Route::delete('/{id}', [GaleriController::class, 'destroy'])->name('dashboard.galeri.foto.destroy');
    });

    // VIDEO
    Route::prefix('dashboard/galeri/video')->group(function () {
        Route::get('/create', [GaleriVideoController::class, 'create'])->name('dashboard.galeri.video.create');
        Route::post('/', [GaleriVideoController::class, 'store'])->name('dashboard.galeri.video.store');
        Route::get('/{id}/edit', [GaleriVideoController::class, 'edit'])->name('dashboard.galeri.video.edit');
        Route::put('/{id}', [GaleriVideoController::class, 'update'])->name('dashboard.galeri.video.update');
        Route::delete('/{id}', [GaleriVideoController::class, 'destroy'])->name('dashboard.galeri.video.destroy');
    });
});
