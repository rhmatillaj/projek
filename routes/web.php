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

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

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

// Dashboard guru
Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/teacher/dashboard', [DashboardController::class, 'teacher'])
        ->name('teacher.dashboard');

    Route::post('/teacher/sessions', [LearningSessionController::class, 'store'])
        ->name('teacher.sessions.store');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Akses siswa melalui QR Code atau kode akses
Route::get('/student/play/{token}', [LearningSessionController::class, 'play'])
    ->middleware('throttle:30,1')
    ->name('student.play');

Route::post('/student/access-code', [LearningSessionController::class, 'playByCode'])
    ->middleware('throttle:5,1')
    ->name('student.access-code');

// Redirect dashboard berdasarkan role
Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

// Pengelolaan data melalui endpoint API berbasis session login
Route::prefix('api')->middleware('auth')->group(function () {

    // Pengelolaan siswa
    Route::middleware('role:admin,teacher')->group(function () {
        Route::apiResource('students', StudentController::class);
    });

    // Membaca game dan materi
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/games', [GameController::class, 'index']);
        Route::get('/games/{game}', [GameController::class, 'show']);

        Route::get('/materials', [MaterialController::class, 'index']);
        Route::get('/materials/{material}', [MaterialController::class, 'show']);
    });

    // Pengelolaan game dan materi oleh admin
    Route::middleware('role:admin')->group(function () {
        Route::post('/games', [GameController::class, 'store']);
        Route::put('/games/{game}', [GameController::class, 'update']);
        Route::patch('/games/{game}', [GameController::class, 'update']);
        Route::delete('/games/{game}', [GameController::class, 'destroy']);

        Route::post('/materials', [MaterialController::class, 'store']);
        Route::put('/materials/{material}', [MaterialController::class, 'update']);
        Route::patch('/materials/{material}', [MaterialController::class, 'update']);
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy']);

        Route::apiResource(
            'material-options',
            MaterialOptionController::class
        );
    });

    // Hasil pembelajaran untuk admin dan guru
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get(
            '/session-games/{sessionGame}/results',
            [LearningResultController::class, 'index']
        );

        Route::get(
            '/session-games/{sessionGame}/results/{result}',
            [LearningResultController::class, 'show']
        );

        Route::put(
            '/session-games/{sessionGame}/results/{result}',
            [LearningResultController::class, 'update']
        );

        Route::patch(
            '/session-games/{sessionGame}/results/{result}',
            [LearningResultController::class, 'update']
        );
    });

    // Laporan
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/reports/overview', [ReportController::class, 'overview']);
        Route::get('/reports/students', [ReportController::class, 'students']);
        Route::get('/reports/students/{student}', [ReportController::class, 'student']);
    });

    // Log aktivitas
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show']);
    });

    // Pengelolaan sesi pembelajaran oleh admin dan guru
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/sessions', [LearningSessionController::class, 'index']);
        Route::get('/sessions/{session}', [LearningSessionController::class, 'show']);
        Route::post('/sessions', [LearningSessionController::class, 'store']);

        Route::post(
            '/sessions/{session}/finish',
            [LearningSessionController::class, 'finish']
        );

        Route::post(
            '/session-games/{sessionGame}/start',
            [LearningSessionController::class, 'startGame']
        );

        Route::post(
            '/session-games/{sessionGame}/finish',
            [LearningSessionController::class, 'finishGame']
        );
    });
});

// Endpoint permainan siswa
// Tidak menggunakan auth karena siswa masuk melalui QR Code/kode akses.
// Validasi sesi dilakukan di StudentGameController.
Route::prefix('student/game')
    ->middleware('throttle:60,1')
    ->group(function () {

        Route::get('/games', [StudentGameController::class, 'games']);

        Route::get(
            '/{sessionGame}/materials',
            [StudentGameController::class, 'materials']
        );

        Route::get(
            '/{sessionGame}/materials/{material}',
            [StudentGameController::class, 'material']
        );

        Route::post(
            '/{sessionGame}/answers',
            [StudentGameController::class, 'submitAnswer']
        )->middleware('throttle:30,1');
    });

require __DIR__ . '/auth.php';
