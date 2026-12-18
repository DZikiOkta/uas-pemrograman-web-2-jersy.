<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;


// ================================================================
// 1. ROUTE AUTENTIKASI (LOGIN & LOGOUT)
//    Bisa diakses oleh siapa saja sebelum login
// ================================================================

// Menampilkan halaman form Login saat membuka alamat utama (http://127.0.0.1:8000)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Memproses email & password yang dikirim dari form Login
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

// Mengeluarkan admin dari sesi login dan mengembalikan ke halaman Login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ================================================================
// 2. ROUTE HALAMAN ADMIN (WAJIB LOGIN / DILINDUNGI MIDDLEWARE AUTH)
//    Jika belum login, otomatis diarahkan balik ke halaman Login ('/')
// ================================================================
Route::middleware('auth')->group(function () {

    // Mencetak & mengunduh laporan stok jersey dalam bentuk file PDF
    Route::get('/products-pdf', [ProductController::class, 'cetakPdf'])->name('products.pdf');

    // Membuat semua route CRUD produk jersey secara otomatis:
    // index (tampil data), store (tambah), update (edit), destroy (hapus)
    Route::resource('products', ProductController::class);

    // Route Transaksi Penjualan (Kasir)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    // Route untuk mencetak struk/nota per transaksi ke PDF
    Route::get('/transactions/{id}/struk', [TransactionController::class, 'cetakStruk'])->name('transactions.struk');
    // Route untuk mencetak rekap laporan penjualan ke PDF
    Route::get('/transactions-pdf', [TransactionController::class, 'cetakLaporan'])->name('transactions.pdf');

});