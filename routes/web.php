<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes untuk Siswa (harus login)
Route::middleware(['auth'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
});

// Routes untuk Pembimbing (harus login)
Route::middleware(['auth'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/', [PembimbingController::class, 'index'])->name('index');
    Route::get('/rekap', [PembimbingController::class, 'rekap'])->name('rekap');
    Route::post('/pesan/{id}', [PembimbingController::class, 'updatePesan'])->name('pesan');
    Route::post('/alpa', [PembimbingController::class, 'tandaiAlpa'])->name('alpa');
});

// Routes untuk Admin 
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Siswa CRUD
    Route::get('siswa', [UserController::class, 'siswa'])->name('siswa.index');
    Route::get('siswa/create', [UserController::class, 'siswaCreate'])->name('siswa.create');
    Route::post('siswa', [UserController::class, 'siswaStore'])->name('siswa.store');
    Route::get('siswa/{id}/edit', [UserController::class, 'siswaEdit'])->name('siswa.edit');
    Route::put('siswa/{id}', [UserController::class, 'siswaUpdate'])->name('siswa.update');
    Route::delete('siswa/{id}', [UserController::class, 'siswaDestroy'])->name('siswa.destroy');

    // Pembimbing CRUD
    Route::get('pembimbing', [UserController::class, 'pembimbing'])->name('pembimbing.index');
    Route::get('pembimbing/create', [UserController::class, 'pembimbingCreate'])->name('pembimbing.create');
    Route::post('pembimbing', [UserController::class, 'pembimbingStore'])->name('pembimbing.store');
    Route::get('pembimbing/{id}/edit', [UserController::class, 'pembimbingEdit'])->name('pembimbing.edit');
    Route::put('pembimbing/{id}', [UserController::class, 'pembimbingUpdate'])->name('pembimbing.update');
    Route::delete('pembimbing/{id}', [UserController::class, 'pembimbingDestroy'])->name('pembimbing.destroy');

    // Assign
    Route::get('assign', [UserController::class, 'assignIndex'])->name('assign.index');
    Route::post('assign', [UserController::class, 'assignStore'])->name('assign.store');
    Route::delete('assign/{id}', [UserController::class, 'assignDestroy'])->name('assign.destroy');
});

require __DIR__.'/auth.php';