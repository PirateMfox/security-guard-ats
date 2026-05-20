<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\HrController;

Route::get('/', function () {
    return view('welcome');
});

// 1. MAIN DASHBOARD ROUTER (Ma-redirect base sa role sang user)
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    
    if ($role === 'admin') {
        return redirect()->route('admin.logs');
    } elseif ($role === 'hr') {
        return redirect()->route('hr.dashboard');
    }
    
    // Kung applicant, diretsuhon sa ilang form / dashboard
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// 2. COMMON ROUTES (Bisan sin-o nga naka-login (Admin/HR/Applicant) pwede mag-edit sang ila account profile)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 3. APPLICANT ROUTES (Role: applicant) - Sila lang maka-access sang apply forms
Route::middleware(['auth', 'role:applicant'])->group(function () {
    Route::get('/apply', [ApplicantController::class, 'create']);
    Route::post('/apply', [ApplicantController::class, 'store']);
    Route::post('/apply/documents', [ApplicantController::class, 'uploadDocuments'])->name('applicant.uploadDocuments');
    Route::get('/applicants/download-confirmation/{id}', [ApplicantController::class, 'printConfirmation'])->name('applicants.printConfirmation');
});


// 4. HR ROUTES (Role: hr) - Para lang gid ini sa HR Management
Route::middleware(['auth', 'role:hr'])->group(function () {
    Route::get('/hr/dashboard', [HrController::class, 'index'])->name('hr.dashboard');
    
    // >>> GINDUGANG PARA SA VIEW FULL APPLICATION PROFILE <<<
    Route::get('/hr/applicant/{id}', [HrController::class, 'show'])->name('hr.applicant.show');
    
    Route::patch('/hr/applicants/{id}/status', [HrController::class, 'updateStatus'])->name('hr.updateStatus');
    Route::get('/hr/export', [HrController::class, 'exportCsv'])->name('hr.exportCsv');
    Route::post('/hr/applicant/{applicant}/reject-file/{file_type}', [HrController::class, 'rejectFile'])->name('hr.rejectFile');
    
    // GINDUGANG PARA SA SCHEDULING
    Route::post('/hr/applicants/{id}/schedule', [HrController::class, 'scheduleInterview'])->name('hr.schedule');
});


// 5. ADMIN ROUTES (Role: admin) - Diri na ginsaylo ang Activity Logs para sa Audit Trail!
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Na-update ang URL kag Name pakadto sa admin
    Route::get('/admin/activity-logs', [HrController::class, 'activityLogs'])->name('admin.logs');
});


// GOOGLE AUTH ROUTES
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';