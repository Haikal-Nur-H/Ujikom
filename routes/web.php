<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Http\Controllers\BarangController;
use App\Models\Jenis;
use App\Http\Controllers\JenisController;
use App\Models\Penjualan;
use App\Http\Controllers\PenjualanController;
use App\Models\DetailPenjualan;
use App\Http\Controllers\DetailPenjualanController;
use App\Models\Login;
use App\Http\Controllers\LoginController;


Route::post('/login', [LoginController::class, 'login'])->name('login.post');;
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showloginform'])->name('login');

Route::get('/', function() {
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard', function() {
    return redirect('dashboard');
});

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');

Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');

Route::get('/jenis', [JenisController::class, 'index'])->name('jenis.index');
Route::get('/jenis/create', [JenisController::class, 'create'])->name('jenis.create');
Route::post('/jenis', [JenisController::class, 'store'])->name('jenis.store');
Route::get('/jenis/{id}', [JenisController::class, 'show'])->name('jenis.show');
Route::get('/jenis/{id}/edit', [JenisController::class, 'edit'])->name('jenis.edit');
Route::put('/jenis/{id}', [JenisController::class, 'update'])->name('jenis.update');
Route::delete('/jenis/{id}', [JenisController::class, 'destroy'])->name('jenis.destroy');
Route::get('/jenis/{id}', [JenisController::class, 'show'])->name('jenis.show');


Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{id}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');

Route::get('/detail', [DetailPenjualanController::class, 'index'])->name('detail_penjualan.index');
Route::get('/detail/create', [DetailPenjualanController::class, 'create'])->name('detail_penjualan.create');
Route::post('/detail', [DetailPenjualanController::class, 'store'])->name('detail_penjualan.store');
Route::get('/detail/{id}/edit', [DetailPenjualanController::class, 'edit'])->name('detail_penjualan.edit');
Route::put('/detail/{id}', [DetailPenjualanController::class, 'update'])->name('detail_penjualan.update');
Route::delete('/detail/{id}', [DetailPenjualanController::class, 'destroy'])->name('detail_penjualan.destroy');
Route::get('/detail/{id}', [DetailPenjualanController::class, 'show'])->name('detail_penjualan.show');

