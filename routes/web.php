

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AdminLoginController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Define the welcome route with a name
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome'); // Adding the name for the route

Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
        Route::get('/pengaduan/{pengaduan}', [AdminController::class, 'show'])->name('admin.pengaduan.show');
        Route::put('/pengaduan/{pengaduan}', [AdminController::class, 'update'])->name('admin.pengaduan.update');
        Route::delete('/pengaduan/{pengaduan}', [AdminController::class, 'destroy'])->name('admin.pengaduan.destroy');
    });
});
