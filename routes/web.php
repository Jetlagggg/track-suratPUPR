<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kita atur alur aplikasi.
| Aturan Baru: Halaman utama (/) langsung arahkan ke Login.
|
*/

// 1. HALAMAN UTAMA -> LANGSUNG LOGIN
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. DASHBOARD & FITUR SURAT (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [SuratController::class, 'index'])->name('dashboard');

    // CRUD Surat
    Route::get('/input-surat', [SuratController::class, 'create'])->name('surat.create');
    Route::post('/simpan-surat', [SuratController::class, 'store'])->name('surat.store');
    Route::get('/surat/{id}', [SuratController::class, 'show'])->name('surat.show');     // Detail & Tracking
    Route::get('/surat/{id}/edit', [SuratController::class, 'edit'])->name('surat.edit'); // Edit
    Route::put('/surat/{id}', [SuratController::class, 'update'])->name('surat.update');  // Update
    Route::delete('/surat/{id}', [SuratController::class, 'destroy'])->name('surat.destroy'); // Hapus
    Route::get('/cetak-laporan', [SuratController::class, 'cetakLaporan'])->name('surat.cetak');

    // Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/keluar-sekarang', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout.manual'); // <-- Kita namakan jalur ini 'logout.manual'
// Load file auth.php (untuk Login, Register, Logout)
require __DIR__.'/auth.php';