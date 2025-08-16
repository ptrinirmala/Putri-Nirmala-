<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\{
    AnimalController,
    AnimalEntryController,
    AnimalExitController,
    DashboardController,
    ExportController,
    AuthController
};

// Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ⛔ Root redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/ganti-akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/ganti-akun', [ProfileController::class, 'update'])->name('profile.update');
});

// ✅ Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/riwayat', [App\Http\Controllers\RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('animals', AnimalController::class);
    Route::resource('animal_entries', AnimalEntryController::class);
    Route::resource('animal_exits', AnimalExitController::class);
    Route::get('/animal_exits/{id}/edit', [AnimalExitController::class, 'edit'])->name('animal_exits.edit');
    Route::put('/animal_exits/{id}', [AnimalExitController::class, 'update'])->name('animal_exits.update');
    Route::get('/animals/export/pdf', [AnimalController::class, 'exportPdf'])->name('animals.exportPdf');
    Route::get('/export/entries/pdf', [AnimalEntryController::class, 'exportPdf'])->name('export.entries.pdf');
    // Ekspor PDF Hewan Masuk
    Route::get('/animal_entries/export/pdf', [AnimalEntryController::class, 'exportPdf'])->name('animal_entries.export.pdf');

    // Ekspor PDF Hewan Keluar
    Route::get('/animal_exits/export/pdf', [AnimalExitController::class, 'exportPdf'])->name('animal_exits.export.pdf');

    Route::get('/animals/{id}/history', [AnimalController::class, 'history'])->name('animals.history');
    Route::get('/animals/export/pdf', [AnimalController::class, 'exportPdf'])->name('animals.exportPdf');


});
