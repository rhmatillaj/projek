<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionController;

Route::get('/', function () {
    return view('welcome');
});

// Route demo game Kenali Benda
Route::get('/games/kenali-benda', function () {
    return view('games.kenali-benda');
})->name('games.kenali-benda');

// Route khusus guru yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::post('/teacher/sessions', [
        LearningSessionController::class,
        'store'
    ])->name('teacher.sessions.store');
});

// Route siswa tanpa login, tetapi wajib memiliki token valid
Route::get('/student/play/{token}', [
    LearningSessionController::class,
    'play'
])->name('student.play');
