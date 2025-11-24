<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ============================
//   AUTH (hanya admin login)
// ============================
Auth::routes();

// ============================
//   KATEGORI BARANG (CRUD)
// ============================
Route::resource('kategori', KategoriBarangController::class);

// ============================
//   BARANG (CRUD)
// ============================
Route::resource('barang', BarangController::class);

// ============================
//   TRANSAKSI BARANG
//   (Tanpa edit/delete karena tidak diminta)
// ============================
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');




