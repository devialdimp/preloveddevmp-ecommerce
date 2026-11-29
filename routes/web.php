<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\ShowbeliController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\tbPembelianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('customerlogin', [AuthController::class, 'customer_login'])->name('customer_login');
Route::post('customer_login', [AuthController::class, 'customer_process_login'])->name('customer_process_login');
Route::get('customer_register', [AuthController::class, 'customer_register'])->name('customer_register');
Route::post('customer_register', [AuthController::class, 'customer_proses_register'])->name('customer_proses_register');
Route::get('/', function () {
    return view('frontend.beranda.beranda');
});
Route::resource('belanja', BelanjaController::class);

Route::get('detailproduk', function () {
    return view('frontend.halaman.detailproduk');
});
Route::group(['middleware' => 'auth'], function () {

    Route::get('keranjang', function () {
        return view('frontend.halaman.keranjang');
    });
    Route::get('/checkout/{id}', function () {
        return view('frontend.halaman.checkout');
    });
    Route::resource('/checkout', CheckoutController::class);
    Route::resource('keranjang', 'App\Http\Controllers\KeranjangController');
    Route::patch('/keranjang/update', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::post('updatePesanan/{id}', [PenjualanController::class, 'updatePesanan'])->name('updatePesanan');
    Route::post('logout', [AuthController::class, 'logout']);
});
Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'process_login'])->name('process_login');
Route::get('logout', [AuthController::class, 'logout']);
Route::get('customerlogout', [AuthController::class, 'logout']);
Route::get('admin', function () {
    return view('backend.index');
});
Route::resource('stokbarang', StokBarangController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('satuan', SatuanController::class);
