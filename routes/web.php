<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\PermintaanController;
use App\Http\Middleware\CheckRole;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role == 'gudang') {
        return redirect()->route('gudang.bahan_baku.index');
    } elseif ($user->role == 'dapur') {
        return redirect()->route('dapur.permintaan.index');
    }

    return 'Role tidak dikenali.';
})->middleware('auth')->name('dashboard');


Route::middleware(['auth', CheckRole::class . ':gudang'])->prefix('gudang')->group(function () {
    Route::get('/bahan-baku', [BahanBakuController::class, 'index'])->name('gudang.bahan_baku.index');
    Route::get('/bahan-baku/create', [BahanBakuController::class, 'create'])->name('gudang.bahan_baku.create');
    Route::post('/bahan-baku', [BahanBakuController::class, 'store'])->name('gudang.bahan_baku.store');
    Route::get('/bahan-baku/{bahanBaku}/edit', [BahanBakuController::class, 'edit'])->name('gudang.bahan_baku.edit');
    Route::put('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'update'])->name('gudang.bahan_baku.update');
    Route::delete('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'destroy'])->name('gudang.bahan_baku.destroy');
});


Route::middleware(['auth', CheckRole::class . ':dapur'])->prefix('dapur')->group(function () {
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('dapur.permintaan.index');
    Route::get('/permintaan/create', [PermintaanController::class, 'create'])->name('dapur.permintaan.create');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('dapur.permintaan.store');
});

Route::get('/permintaan/{permintaan}', [\App\Http\Controllers\PermintaanController::class, 'show'])->name('dapur.permintaan.show');