<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionController;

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
