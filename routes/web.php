<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\UserController; // PASTIKAN INI ADA
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ======================
// PUBLIC ROUTES
// ======================
Route::get('/', function () {
    return view('welcome');
});

// ======================
// AUTHENTICATED ROUTES
// ======================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD & PROFILE
    Route::get('/dashboard', [Controller::class, 'index'])->name('dashboard');
    
    // Profile routes (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // PENDUDUK
    Route::get('/dashboard/penduduk/{id_penduduk}', [Controller::class, 'pendudukDetail'])
        ->name('penduduk.detail');
    Route::get('/kajian', [App\Http\Controllers\Controller::class, 'jadwalKajian'])
        ->name('kajian.index');
        
    Route::get('/mbg', [App\Http\Controllers\Controller::class, 'serapanMbgList'])
        ->name('mbg.index');
    // +++ END +++
    // ======================
    // ADMIN ROUTES (USER MANAGEMENT)
    // ======================
    Route::middleware(['role:super_admin,admin_desa'])->prefix('admin')->name('admin.')->group(function() {
        
        // USER MANAGEMENT ROUTES
        Route::prefix('users')->name('users.')->group(function() {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{id}', [UserController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
            
            // Additional routes
            Route::put('/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
            Route::get('/search', [UserController::class, 'search'])->name('search');
        });
    });
    
    // ======================
    // OTHER CRUD ROUTES
    // ======================
    
    // DUSUN
    Route::prefix('dusun')->group(function () {
        Route::post('/', [Controller::class, 'storeDusun'])->name('dusun.store');
        Route::delete('/{id}', [Controller::class, 'destroyDusun'])->name('dusun.destroy');
    });
    
    // BANSOS
    Route::prefix('bansos')->group(function () {
        // Penerima bantuan lama (legacy)
        Route::post('/penduduk', [Controller::class, 'storeBansosPenduduk'])->name('bansos.penduduk.store');
        Route::delete('/{id_bansos}', [Controller::class, 'destroyBansos'])->name('bansos.destroy');
        
        // Penerima bantuan (legacy table)
        Route::post('/penerima', [Controller::class, 'storePenerima'])->name('penerima.store');
        Route::delete('/penerima/{id}', [Controller::class, 'destroyPenerima'])->name('penerima.destroy');
    });
    
    // POSYANDU
    Route::prefix('posyandu')->group(function () {
        // Kegiatan
        Route::post('/', [Controller::class, 'storePosyandu'])->name('posyandu.store');
        Route::delete('/{id}', [Controller::class, 'destroyPosyandu'])->name('posyandu.destroy');
        
        // Peserta (Ibu)
        Route::post('/peserta', [Controller::class, 'storePesertaPosyandu'])->name('peserta.posyandu.store');
        Route::delete('/peserta/{id}', [Controller::class, 'destroyPesertaPosyandu'])->name('peserta.posyandu.destroy');
        
        // Anak
        Route::post('/anak', [Controller::class, 'storeAnakPosyandu'])->name('anak.posyandu.store');
        Route::delete('/anak/{id}', [Controller::class, 'destroyAnakPosyandu'])->name('anak.posyandu.destroy');
    });
    
    // PETA WILAYAH
    Route::prefix('peta-wilayah')->group(function () {
        Route::post('/', [Controller::class, 'storePetaWilayah'])->name('peta.wilayah.store');
        Route::put('/{id}', [Controller::class, 'updatePetaWilayah'])->name('peta.wilayah.update');
        Route::delete('/{id}', [Controller::class, 'destroyPetaWilayah'])->name('peta.wilayah.destroy');
    });
    
    // SERAPAN MBG
    Route::prefix('serapan-mbg')->group(function () {
        Route::post('/', [Controller::class, 'storeSerapanMbg'])->name('serapan.mbg.store');
    });
    
    // KAJIAN
    Route::prefix('kajian')->group(function () {
        Route::post('/', [Controller::class, 'simpanKajian'])->name('kajian.store');
    });
    
    // SURAT
    Route::prefix('surat')->group(function () {
        Route::post('/', [Controller::class, 'storeSurat'])->name('surat.store');
        Route::post('/{id}/tandatangan', [Controller::class, 'tandatanganSurat'])->name('surat.tandatangan');
        Route::get('/{id}/pdf', [Controller::class, 'pdfSurat'])->name('surat.pdf');
    });
});
//// routes/web.php (di dalam admin group)
// routes/web.php
Route::prefix('admin')->name('admin.')->group(function() {
    // User Management
    Route::prefix('users')->name('users.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        
        // Tambah route untuk permissions
        Route::get('/{id}/permissions', [UserController::class, 'editPermissions'])->name('permissions');
        
        // Routes lainnya...
    });
    
    // Role Permissions
    Route::get('/roles/{role}/permissions', [RolePermissionController::class, 'edit'])->name('roles.permissions.edit');
    Route::put('/roles/{role}/permissions', [RolePermissionController::class, 'update'])->name('roles.permissions.update');
});
// routes/web.php atau routes/admin.php
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // ... routes lainnya
    
   // User Management Routes
    Route::resource('users', UserController::class);
    
    // Custom routes untuk user management
    Route::get('/users/{id}/permissions', [UserController::class, 'editPermissions'])
        ->name('users.permissions');
    
    Route::put('/users/{id}/permissions', [UserController::class, 'updatePermissions'])
        ->name('users.permissions.update');
    
    Route::put('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');
    
    Route::get('/users/search', [UserController::class, 'search'])
        ->name('users.search');
        
});


// ======================
// API ROUTES (NO AUTH NEEDED)
// ======================
Route::prefix('api')->group(function () {
    Route::get('/bantuan', [Controller::class, 'getBantuanData'])->name('api.bantuan');
    Route::get('/statistik-dusun', [Controller::class, 'getStatistikDusun'])->name('api.statistik.dusun');
    Route::get('/kajian', [Controller::class, 'getKajianData'])->name('api.kajian');
    Route::get('/serapan-mbg/persentase', [Controller::class, 'apiPersentaseMbg'])->name('api.serapan.mbg.persentase');
});

require __DIR__.'/auth.php';