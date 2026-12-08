
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LearningSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    abort_unless(auth()->user()->role === 'admin', 403);

    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

// Dashboard Guru
Route::get('/teacher/dashboard', function () {
    abort_unless(auth()->user()->role === 'teacher', 403);

    return view('teacher.dashboard');
})->middleware('auth')->name('teacher.dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/teacher/sessions', [LearningSessionController::class, 'store'])
        ->name('teacher.sessions.store');
});

// Akses permainan siswa
Route::get('/student/play/{token}', [LearningSessionController::class, 'play'])
    ->name('student.play');

Route::post('/student/access-code', [LearningSessionController::class, 'playByCode'])
    ->middleware('throttle:5,1')
    ->name('student.access-code');

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
