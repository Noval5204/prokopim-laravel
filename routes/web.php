<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PidatoController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GaleriVideoController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', [PagesController::class, 'beranda'])->name('beranda');

Route::prefix('profil')->group(function () {
    Route::get('/gambaran-umum', [PagesController::class, 'gambaranUmum'])->name('profil.gambaran');
    Route::get('/tugas-fungsi', [PagesController::class, 'tugasFungsi'])->name('profil.tugas');
    Route::get('/visi-misi', [PagesController::class, 'visiMisi'])->name('profil.visi');
    Route::get('/struktur', [PagesController::class, 'struktur'])->name('profil.struktur');
});

Route::get('/layanan', [PagesController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [PagesController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| BERITA PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])
    ->whereNumber('id')
    ->name('berita.show');

/*
|--------------------------------------------------------------------------
| LIKE & COMMENT PUBLIK
|--------------------------------------------------------------------------
*/
Route::post('/berita/{id}/like', [LikeController::class, 'store'])
    ->whereNumber('id')
    ->name('berita.like');

Route::post('/berita/{id}/comment', [CommentController::class, 'store'])
    ->whereNumber('id')
    ->name('berita.comment');

/*
|--------------------------------------------------------------------------
| PIDATO & GALERI PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/pidato', [PidatoController::class, 'publicIndex'])->name('pidato.index');
Route::get('/galeri/foto', [GaleriController::class, 'index'])->name('galeri.foto.index');
Route::get('/galeri/video', [GaleriVideoController::class, 'index'])->name('galeri.video.index');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {

    // Dashboard home
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // ================= BERITA CRUD =================
    Route::prefix('berita')->name('berita.')->group(function () {

        // 🔥 INI YANG DIUBAH (WAJIB)
        Route::get('/', [BeritaController::class, 'dashboardIndex'])->name('index');

        Route::get('/create', [BeritaController::class, 'create'])->name('create');
        Route::post('/', [BeritaController::class, 'store'])->name('store');
        Route::get('/{berita}/edit', [BeritaController::class, 'edit'])->name('edit');
        Route::put('/{berita}', [BeritaController::class, 'update'])->name('update');
        Route::delete('/{berita}', [BeritaController::class, 'destroy'])->name('destroy');
    });

    // PIDATO CRUD
    Route::prefix('pidato')->name('pidato.')->group(function () {
        Route::get('/', [PidatoController::class, 'index'])->name('index');
        Route::get('/create', [PidatoController::class, 'create'])->name('create');
        Route::post('/', [PidatoController::class, 'store'])->name('store');
        Route::get('/{pidato}/edit', [PidatoController::class, 'edit'])->name('edit');
        Route::put('/{pidato}', [PidatoController::class, 'update'])->name('update');
        Route::delete('/{pidato}', [PidatoController::class, 'destroy'])->name('destroy');
    });

    // Galeri Foto CRUD
    Route::prefix('galeri/foto')->name('galeri.foto.')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('index');
        Route::get('/create', [GaleriController::class, 'create'])->name('create');
        Route::post('/', [GaleriController::class, 'store'])->name('store');
        Route::get('/{galeri}/edit', [GaleriController::class, 'edit'])->name('edit');
        Route::put('/{galeri}', [GaleriController::class, 'update'])->name('update');
        Route::delete('/{galeri}', [GaleriController::class, 'destroy'])->name('destroy');
    });

    // Galeri Video CRUD
    // Galeri Video CRUD (DASHBOARD)
    Route::prefix('galeri/video')->name('galeri.video.')->group(function () {

        Route::get('/', [GaleriVideoController::class, 'dashboardIndex'])->name('index');

        Route::get('/create', [GaleriVideoController::class, 'create'])->name('create');
        Route::post('/', [GaleriVideoController::class, 'store'])->name('store');
        Route::get('/{video}/edit', [GaleriVideoController::class, 'edit'])->name('edit');
        Route::put('/{video}', [GaleriVideoController::class, 'update'])->name('update');
        Route::delete('/{video}', [GaleriVideoController::class, 'destroy'])->name('destroy');
    });


    // Redirect dashboard/galeri ke galeri foto
    Route::get('/galeri', function () {
        return view('galeri.index');
    })->name('galeri.index');
});
