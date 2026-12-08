<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LearningSessionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LearningResultController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentGameController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialOptionController;

// ========================================
// PREVIEW HALAMAN GURU
// ========================================

Route::prefix('teacher')->group(function () {

    Route::get('/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard');

    Route::get('/students', function () {
        return view('teacher.students');
    })->name('teacher.students');

    Route::get('/materials', function () {
        return view('teacher.materials');
    })->name('teacher.materials');

    Route::get('/games', function () {
        return view('teacher.games');
    })->name('teacher.games');

    Route::get('/sessions', function () {
        return view('teacher.sessions');
    })->name('teacher.sessions');

    Route::get('/profile', function () {
        return view('teacher.profile');
    })->name('teacher.profile');

});

// ========================================
// BACKEND SESI BELAJAR
// ========================================

Route::middleware(['auth'])->group(function () {
    Route::post('/teacher/sessions', [
        LearningSessionController::class,
        'store'
    ])->name('teacher.sessions.store');
});

// ========================================
// AKSES SISWA DENGAN TOKEN
// ========================================

Route::get('/student/play/{token}', [
    LearningSessionController::class,
    'play'
])->name('student.play');
