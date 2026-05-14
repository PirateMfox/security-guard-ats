<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\HrController;
use App\Http\Middleware\IsAdmin;

Route::get('/', function () {
    return view('welcome');
});

// GIN-UPDATE: Dashboard Route (I-redirect ang admin, ipakita ang view sa applicant)
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('hr.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ORDINARY NGA AUTH ROUTES (Makasulod ang Admin kag Applicant)
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Application Routes
    Route::get('/apply', [ApplicantController::class, 'create']);
    Route::post('/apply', [ApplicantController::class, 'store']);
});

// HR ADMIN ROUTES (Protektado sang IsAdmin middleware)
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/hr/dashboard', [HrController::class, 'index'])->name('hr.dashboard');
    Route::patch('/hr/applicants/{id}/status', [HrController::class, 'updateStatus'])->name('hr.updateStatus');
});

// GOOGLE AUTH ROUTES
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';