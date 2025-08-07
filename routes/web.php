<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Models\Layanan;
use App\Models\Pesanan;

// Redirect ke dashboard jika sudah login
Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware(['auth']);

// Grup route untuk user yang sudah login & terverifikasi
Route::middleware(['auth', 'verified'])->group(function () {

    // Route dashboard utama
    Route::get('/dashboard', function () {
        $jumlahLayanan = Layanan::count();
        $jumlahPesanan = Pesanan::count();
        $pesananTerbaru = Pesanan::latest()->take(5)->get(); // Tampilkan 5 pesanan terakhir

        return view('dashboard', compact('jumlahLayanan', 'jumlahPesanan', 'pesananTerbaru'));
    })->name('dashboard');

    // Tambah route manual create pesanan
Route::get('/pesanan/create', [PesananController::class, 'create'])->name('pesanan.create');


    // CRUD Resource: Layanan & Pesanan
    Route::resource('layanans', LayananController::class);
    Route::resource('pesanans', PesananController::class);

    // Filter status pesanan
    Route::get('/pesanans/filter/{status}', [PesananController::class, 'filterByStatus'])->name('pesanans.filter');

    // Upload/Edit bukti pembayaran
    Route::get('/pesanans/{pesanan}/upload-bukti', [PesananController::class, 'showUploadForm'])->name('pesanans.upload.form');
    Route::post('/pesanans/{pesanan}/upload-bukti', [PesananController::class, 'uploadBukti'])->name('pesanans.upload');

    // Hapus bukti pembayaran
    Route::delete('/pesanans/{pesanan}/bukti', [PesananController::class, 'deleteBukti'])->name('pesanans.deleteBukti');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Autentikasi (Laravel Breeze/Fortify)
require __DIR__.'/auth.php';

// Fallback jika halaman tidak ditemukan (404)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
