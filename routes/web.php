<?php

use App\Http\Controllers\ProfileController;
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

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);
    Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::resource('enrollments', \App\Http\Controllers\Admin\EnrollmentController::class);
    Route::resource('classes', \App\Http\Controllers\Admin\ClassController::class);
    Route::resource('fees', \App\Http\Controllers\Admin\FeeController::class);
    Route::post('fees/{fee}/mark-paid', [\App\Http\Controllers\Admin\FeeController::class, 'markPaid'])->name('fees.mark-paid');
    Route::post('fees/auto-generate', [\App\Http\Controllers\Admin\FeeController::class, 'autoGenerate'])->name('fees.auto-generate');
    Route::resource('flags', \App\Http\Controllers\Admin\FlagController::class)->only(['index']);
    Route::post('flags/{flag}/resolve', [\App\Http\Controllers\Admin\FlagController::class, 'resolve'])->name('flags.resolve');
    Route::post('flags/{flag}/note', [\App\Http\Controllers\Admin\FlagController::class, 'addNote'])->name('flags.note');
    Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);
    Route::resource('exams', \App\Http\Controllers\Admin\ExamController::class);
    Route::resource('results', \App\Http\Controllers\Admin\ResultController::class);
    Route::resource('hifz', \App\Http\Controllers\Admin\HifzController::class);
    Route::resource('certificates', \App\Http\Controllers\Admin\CertificateController::class);
});

// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function () {
        return view('teacher.dashboard');
    })->name('dashboard');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');
});

// Parent Routes
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', function () {
        return view('parent.dashboard');
    })->name('dashboard');
});

require __DIR__.'/auth.php';