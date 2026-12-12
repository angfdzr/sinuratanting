<?php

use App\Http\Controllers\ArpelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DokumenDasarHukumController;
use App\Http\Controllers\KategoriDasarHukumController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\PnbpController;
use App\Http\Controllers\SopController;
use App\Http\Controllers\SosmedController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\SyaratController;
use App\Http\Controllers\TataCaraController;
use App\Http\Controllers\Users\AreaPelayananController;
use App\Http\Controllers\Users\BeritaController;
use App\Http\Controllers\Users\ContactController as UsersContactController;
use App\Http\Controllers\Users\DasarHukumController;
use App\Http\Controllers\Users\HomeController;
use App\Http\Controllers\Users\InformasiCuacaController;
use App\Http\Controllers\Users\PnbpController as UsersPnbpController;
use App\Http\Controllers\Users\ProdukController;
use App\Http\Controllers\Users\SejarahController;
use App\Http\Controllers\Users\SopController as UsersSopController;
use App\Http\Controllers\Users\StrukturController as UsersStrukturController;
use App\Http\Controllers\Users\SyaratLayananController;
use App\Http\Controllers\Users\TataCaraController as UsersTataCaraController;
use App\Http\Controllers\Users\TugasFungsi;
use App\Http\Controllers\Users\VisiMisiCotroller;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VisiMisiController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sejarah', [SejarahController::class, 'index'])->name('sejarah');

Route::get('/visi-misi', [VisiMisiCotroller::class, 'index'])->name('visi-misi');

Route::get('/tugas-fungsi', [TugasFungsi::class, 'index'])->name('tugas-fungsi');

Route::get('/struktur-organisasi', [UsersStrukturController::class, 'index'])->name('struktur-organisasi');

Route::get('/dasar-hukum', [DasarHukumController::class, 'index'])->name('dasar-hukum');

Route::get('/area-pelayanan', [AreaPelayananController::class, 'index'])->name('area-pelayanan');

Route::get('/informasi-cuaca', [InformasiCuacaController::class, 'index'])->name('informasi-cuaca');

Route::get('/tata-cara', [UsersTataCaraController::class, 'index'])->name('tata-cara');

Route::get('/syarat-layanan', [SyaratLayananController::class, 'index'])->name('syarat-layanan');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');

Route::get('/pnbp-rambu', [UsersPnbpController::class, 'index'])->name('pnbp');

Route::get('/sop', [UsersSopController::class, 'index'])->name('sop');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk');

Route::get('/contact', [UsersContactController::class, 'index'])->name('kontak');

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest');
Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('users')->as('users.')->controller(UserController::class)->group(function () {
        Route::post('/ganti-password', 'gantiPassword')->name('ganti-password');
    });

    Route::prefix('contacts')
        ->as('contacts.')
        ->controller(ContactController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update', 'update')->name('update');
            Route::delete('/destroy', 'destroy')->name('destroy');
        });

    Route::prefix('sosmeds')
        ->as('sosmeds.')
        ->controller(SosmedController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

    Route::prefix('profil')->as('profil.')->group(function () {
        Route::prefix('visi-misi')
            ->as('visi-misi.')
            ->controller(VisiMisiController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::put('/update', 'update')->name('update');
                Route::delete('/destroy', 'destroy')->name('destroy');
            });

        Route::prefix('struktur')
            ->as('struktur.')
            ->controller(StrukturController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::put('/update', 'update')->name('update');
                Route::delete('/destroy', 'destroy')->name('destroy');
            });
    });

    Route::prefix('publikasi')->as('publikasi.')->group(function () {
        Route::prefix('tata-cara')->as('tata-cara.')->controller(TataCaraController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update', 'update')->name('update');
            Route::delete('/destroy', 'destroy')->name('destroy');
        });

        Route::prefix('arpels')->as('arpels.')->controller(ArpelController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update/{arpel}', 'update')->name('update');
            Route::delete('/{arpel}', 'destroy')->name('destroy');
        });

        Route::prefix('syarat-layanan')->as('syarat-layanan.')->controller(SyaratController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update', 'update')->name('update');
            Route::delete('/destroy', 'destroy')->name('destroy');
        });
    });

    Route::prefix('pelayanan')->as('pelayanan.')->group(function () {
        Route::prefix('pnbp')->as('pnbp.')->controller(PnbpController::class)->group(function (){
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update', 'update')->name('update');
            Route::delete('/destroy', 'destroy')->name('destroy');
        });

        Route::prefix('sop')->as('sop.')->controller(SopController::class)->group(function (){
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });

    Route::prefix('pictures')->as('pictures.')->controller(PictureController::class)->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    Route::prefix('dasar-hukum')->as('dasar-hukum.')->group(function () {
        Route::prefix('kategori')->as('kategori.')->controller(KategoriDasarHukumController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        Route::prefix('dokumen')->as('dokumen.')->controller(DokumenDasarHukumController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });

    Route::prefix('videos')->as('videos.')->controller(VideoController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/destroy', 'destroy')->name('destroy');
    });
});