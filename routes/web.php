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

// ✅ Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ganti akun (profile)
    Route::get('/ganti-akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/ganti-akun', [ProfileController::class, 'update'])->name('profile.update');

    // Resource routes
    Route::resource('animals', AnimalController::class);
    Route::resource('animal_entries', AnimalEntryController::class);
    Route::resource('animal_exits', AnimalExitController::class);

    // Export PDF
    Route::get('/animals/export/pdf', [AnimalController::class, 'exportPdf'])->name('animals.exportPdf');
    Route::get('/animal_entries/export/pdf', [AnimalEntryController::class, 'exportPdf'])->name('animal_entries.export.pdf');
    Route::get('/animal_exits/export/pdf', [AnimalExitController::class, 'exportPdf'])->name('animal_exits.export.pdf');

    // Riwayat hewan
    Route::get('/animals/{id}/history', [AnimalController::class, 'history'])->name('animals.history');
    
    
});
