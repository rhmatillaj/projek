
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
// HALAMAN GURU
// ========================================

// Route demo game Kenali Benda
Route::get('/games/kenali-benda', function () {
    return view('games.kenali-benda');
})->name('games.kenali-benda');

// Route game Mengenal Warna
Route::get('/games/mengenal-warna', function () {
    return view('games.mengenal-warna');
})->name('games.mengenal-warna');

// Route game Rutinitas Sehari-hari
Route::get('/games/rutinitas-sehari-hari', function () {
    return view('games.rutinitas-sehari-hari');
})->name('games.rutinitas-sehari-hari');

// Route game Cocokkan Gambar
Route::get('/games/cocokkan-gambar', function () {
    return view('games.cocokkan-gambar');
})->name('games.cocokkan-gambar');

// Route game Ayo Duduk
Route::get('/games/ayo-duduk', function () {
    return view('games.ayo-duduk');
})->name('games.ayo-duduk');

// Route khusus guru yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::post('/teacher/sessions', [
        LearningSessionController::class,
        'store'
    ])->name('teacher.sessions.store');
});
Route::prefix('teacher')
    ->middleware(['auth', 'role:teacher'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('teacher.dashboard');
        })->name('teacher.dashboard');

        Route::get('/dashboard/data', [
            DashboardController::class,
            'teacher'
        ])->name('teacher.dashboard.data');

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

Route::middleware(['auth', 'role:teacher'])->group(function () {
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

// ========================================
// HALAMAN ADMIN
// ========================================

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/dashboard/data', [
            DashboardController::class,
            'admin'
        ])->name('admin.dashboard.data');

        Route::get('/teachers', function () {
            return view('admin.teachers');
        })->name('admin.teachers');

        Route::get('/students', function () {
            return view('admin.students');
        })->name('admin.students');

        Route::get('/games', function () {
            return view('admin.games');
        })->name('admin.games');

        Route::get('/materials', function () {
            return view('admin.materials');
        })->name('admin.materials');

        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('admin.reports');

        Route::get('/profile', function () {
            return view('admin.profile');
        })->name('admin.profile');
    });

require __DIR__.'/auth.php';