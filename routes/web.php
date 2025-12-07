<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BeritaController as FrontendBeritaController;
use App\Http\Controllers\Frontend\LaporanKeuanganController as FrontendLaporanKeuanganController;
use App\Http\Controllers\Frontend\KegiatanController as FrontendKegiatanController;
use App\Http\Controllers\Frontend\PengajuanSuratController as FrontendPengajuanSuratController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\BeritaController;
use App\Http\Controllers\Backend\LaporanKeuanganController;
use App\Http\Controllers\Backend\KegiatanController;
use App\Http\Controllers\Backend\PengajuanSuratController;
use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [FrontendBeritaController::class, 'index'])->name('index');
    Route::get('/{slug}', [FrontendBeritaController::class, 'show'])->name('show');
});

Route::prefix('laporan-keuangan')->name('laporan-keuangan.')->group(function () {
    Route::get('/', [FrontendLaporanKeuanganController::class, 'index'])->name('index');
    Route::get('/{id}', [FrontendLaporanKeuanganController::class, 'show'])->name('show');
});

Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', [FrontendKegiatanController::class, 'index'])->name('index');
    Route::get('/{id}', [FrontendKegiatanController::class, 'show'])->name('show');
});

Route::middleware('auth')->prefix('pengajuan-surat')->name('pengajuan-surat.')->group(function () {
    Route::get('/create', [FrontendPengajuanSuratController::class, 'create'])->name('create');
    Route::post('/', [FrontendPengajuanSuratController::class, 'store'])->name('store');
    Route::get('/status', [FrontendPengajuanSuratController::class, 'status'])->name('status');
    Route::delete('/{id}/cancel', [FrontendPengajuanSuratController::class, 'cancel'])->name('cancel');
    Route::get('/{id}/print', [FrontendPengajuanSuratController::class, 'print'])->name('print');
});

// Backend Routes (Admin)
Route::middleware(['auth', 'admin'])->prefix('backend')->name('backend.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', BeritaController::class)->parameters(['berita' => 'berita']);
    Route::resource('laporan-keuangan', LaporanKeuanganController::class);
    Route::resource('kegiatan', KegiatanController::class);
    Route::resource('users', UserController::class);

    Route::prefix('pengajuan-surat')->name('pengajuan-surat.')->group(function () {
        Route::get('/', [PengajuanSuratController::class, 'index'])->name('index');
        Route::get('/{pengajuanSurat}', [PengajuanSuratController::class, 'show'])->name('show');
        Route::post('/{pengajuanSurat}/approve', [PengajuanSuratController::class, 'approve'])->name('approve');
        Route::post('/{pengajuanSurat}/reject', [PengajuanSuratController::class, 'reject'])->name('reject');
        Route::get('/{pengajuanSurat}/print', [PengajuanSuratController::class, 'print'])->name('print');
    });
});

// Admin Login Routes
Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

Route::post('/admin/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        
        // Check if user is admin
        if (auth()->user()->isAdmin()) {
            return redirect()->intended(route('backend.dashboard'));
        }
        
        // If not admin, logout and redirect back with error
        Auth::logout();
        return back()->with('error', 'Akses ditolak. Anda bukan administrator.');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
})->name('admin.login.post');

require __DIR__.'/auth.php';
